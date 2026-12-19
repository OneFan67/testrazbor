<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\data\ActiveDataProvider;
use app\models\{Brand, CarModel, Generation, Category, Subcategory, Donor, Part, PartPhoto};

class AdminController extends Controller
{
    public $layout = 'admin';

    public function beforeAction($action)
    {
        // Логин всегда доступен без проверки сессии — иначе петля редиректов
        if ($action->id === 'login') {
            return true;
        }
        if (empty(Yii::$app->session->get('admin_logged'))) {
            return $this->redirect('/admin/login');
        }
        return parent::beforeAction($action);
    }

    // ---------- Вход / выход ----------

    public function actionLogin()
    {
        $this->layout = false; // самостоятельная страница без шаблона админки

        if (!empty(Yii::$app->session->get('admin_logged'))) {
            return $this->redirect('/admin');
        }

        if (Yii::$app->request->isPost) {
            $input = (string)Yii::$app->request->post('password', '');
            $real  = (string)(Yii::$app->params['adminPassword'] ?? '');

            if ($real !== '' && hash_equals($real, $input)) {
                Yii::$app->session->set('admin_logged', true);
                return $this->redirect('/admin');
            }
            Yii::$app->session->setFlash('error', 'Неверный пароль');
        }

        return $this->render('login');
    }

    public function actionLogout()
    {
        Yii::$app->session->remove('admin_logged');
        return $this->redirect('/admin/login');
    }

    // ---------- Рабочий стол ----------

    public function actionIndex()
    {
        return $this->render('index', [
            'counts' => [
                'Марки'               => Brand::find()->count(),
                'Модели'              => CarModel::find()->count(),
                'Поколения'           => Generation::find()->count(),
                'Категории запчастей' => Category::find()->count(),
                'Подкатегории'        => Subcategory::find()->count(),
                'Авто-доноры'         => Donor::find()->count(),
                'Запчасти'            => Part::find()->count(),
            ],
        ]);
    }

    // ---------- CRUD: списки ----------

    public function actionList($entity)
    {
        $e = $this->findEntity($entity);
        $query = call_user_func([$e['class'], 'find']);

        $q = trim((string)Yii::$app->request->get('q', ''));
        if ($q !== '') {
            if ($entity === 'part') {
                $query->andWhere(['or',
                    ['like', 'oem', $q],
                    ['like', 'description', $q],
                    ['id' => (int)$q],
                ]);
            } else {
                $query->andWhere(['like', 'name', $q]);
            }
        }

        $provider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 30],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        return $this->render('list', compact('e', 'entity', 'provider', 'q'));
    }

    public function actionCreate($entity)
    {
        $e = $this->findEntity($entity);
        $model = new $e['class']();

        if ($model->load(Yii::$app->request->post())) {
            $this->prepareSlug($model);
            if ($model->save()) {
                if ($entity === 'part') {
                    $this->savePhotos($model);
                    $this->saveFitments($model);
                }
                return $this->redirect("/admin/edit?entity={$entity}&id={$model->id}");
            }
        }

        return $this->render('form', compact('e', 'entity', 'model'));
    }

    public function actionEdit($entity, $id)
    {
        $e = $this->findEntity($entity);
        $model = $this->findModel($e, $id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            if ($entity === 'part') {
                $this->savePhotos($model);
                $this->saveFitments($model);
            }
            Yii::$app->session->setFlash('success', 'Сохранено');
            return $this->redirect("/admin/edit?entity={$entity}&id={$model->id}");
        }

        return $this->render('form', compact('e', 'entity', 'model'));
    }

    public function actionDelete($entity, $id)
    {
        $e = $this->findEntity($entity);
        $this->findModel($e, $id)->delete();
        return $this->redirect("/admin/list?entity={$entity}");
    }

    public function actionPhotoDelete($id)
    {
        if ($photo = PartPhoto::findOne((int)$id)) {
            @unlink(Yii::getAlias('@webroot') . $photo->path);
            $photo->delete();
        }
        return $this->redirect(Yii::$app->request->referrer ?: '/admin');
    }

    // ---------- Служебное ----------

    private function findEntity(string $entity): array
    {
        $map = [
            'brand'       => ['class' => Brand::class,       'label' => 'Марка',              'plural' => 'Марки'],
            'model'       => ['class' => CarModel::class,    'label' => 'Модель',             'plural' => 'Модели'],
            'generation'  => ['class' => Generation::class,  'label' => 'Поколение',          'plural' => 'Поколения'],
            'category'    => ['class' => Category::class,    'label' => 'Категория',          'plural' => 'Категории запчастей'],
            'subcategory' => ['class' => Subcategory::class, 'label' => 'Подкатегория',       'plural' => 'Подкатегории'],
            'donor'       => ['class' => Donor::class,       'label' => 'Авто-донор',         'plural' => 'Авто-доноры'],
            'part'        => ['class' => Part::class,        'label' => 'Запчасть',           'plural' => 'Запчасти'],
        ];
        if (!isset($map[$entity])) {
            throw new NotFoundHttpException('Неизвестный раздел');
        }
        return $map[$entity];
    }

    private function findModel(array $e, $id)
    {
        $model = call_user_func([$e['class'], 'findOne'], (int)$id);
        if (!$model) {
            throw new NotFoundHttpException('Запись не найдена');
        }
        return $model;
    }

    // Если слаг пустой — генерируем из name
    private function prepareSlug($model)
    {
        if ($model->hasAttribute('slug') && trim((string)$model->slug) === '' && !empty($model->name)) {
            $model->slug = self::transliterate($model->name);
        }
    }

    public static function transliterate(string $s): string
    {
        $trans = [
            'а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'e','ж'=>'zh','з'=>'z','и'=>'i',
            'й'=>'y','к'=>'k','л'=>'l','м'=>'m','н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t',
            'у'=>'u','ф'=>'f','х'=>'h','ц'=>'c','ч'=>'ch','ш'=>'sh','щ'=>'sch','ъ'=>'','ы'=>'y','ь'=>'',
            'э'=>'e','ю'=>'yu','я'=>'ya',
        ];
        $s = mb_strtolower($s);
        $s = strtr($s, $trans);
        $s = preg_replace('/[^a-z0-9]+/', '-', $s);
        return trim($s, '-') ?: 'item-' . time();
    }

    private function savePhotos($part)
    {
        $files = UploadedFile::getInstancesByName('photos');
        if (!$files) {
            return;
        }

        $dir = Yii::getAlias('@webroot/uploads/parts');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        foreach ($files as $file) {
            $name = uniqid('p') . '.' . strtolower($file->extension);
            if ($file->saveAs($dir . '/' . $name)) {
                $photo = new PartPhoto();
                $photo->part_id = $part->id;
                $photo->path = '/uploads/parts/' . $name;
                $photo->save(false);
            }
        }
    }

    private function saveFitments($part)
    {
        Yii::$app->db->createCommand()->delete('{{%part_fitment}}', ['part_id' => $part->id])->execute();

        foreach ((array)Yii::$app->request->post('fitment', []) as $value) {
            if (preg_match('/^model_(\d+)$/', $value, $m)) {
                Yii::$app->db->createCommand()->insert('{{%part_fitment}}',
                    ['part_id' => $part->id, 'model_id' => (int)$m[1], 'generation_id' => null])->execute();
            } elseif (preg_match('/^gen_(\d+)$/', $value, $m)) {
                Yii::$app->db->createCommand()->insert('{{%part_fitment}}',
                    ['part_id' => $part->id, 'model_id' => null, 'generation_id' => (int)$m[1]])->execute();
            }
        }
    }
}
