<?php
namespace app\controllers;

use app\models\Brand;
use app\models\CarModel;
use app\models\Category;
use app\models\Generation;
use app\models\Part;
use app\models\Subcategory;
use yii\data\Pagination;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class CatalogController extends Controller
{
    // / — все марки
    public function actionIndex()
    {
        return $this->render('index', [
            'brands' => Brand::find()->orderBy('name')->all(),
        ]);
    }

    // /auto/<brand> — модели марки
    public function actionBrand($brand)
    {
        $brandM = $this->findBrand($brand);
        return $this->render('brand', [
            'brand' => $brandM,
            'models' => $brandM->models,
        ]);
    }

    // /auto/<brand>/<model> — поколения и категории запчастей
    public function actionModel($brand, $model)
    {
        $brandM = $this->findBrand($brand);
        $carModel = $this->findCarModel($brandM, $model);
        return $this->render('model', [
            'brand' => $brandM,
            'carModel' => $carModel,
            'generations' => Generation::find()->where(['model_id' => $carModel->id])->all(),
            'categories' => Category::find()->orderBy('sort, name')->all(),
        ]);
    }

    // /auto/<brand>/<model>/<cat>[/<sub>], опционально с поколением
    public function actionCategory($brand, $model, $cat, $sub = null, $gen = null)
    {
        $brandM = $this->findBrand($brand);
        $carModel = $this->findCarModel($brandM, $model);

        $category = Category::findOne(['slug' => $cat]);
        if (!$category) throw new NotFoundHttpException('Категория не найдена');
        $subcategory = $sub ? Subcategory::findOne(['category_id' => $category->id, 'slug' => $sub]) : null;

        $generation = null;
        $or = ['or', ['part_fitment.model_id' => $carModel->id], ['donor.model_id' => $carModel->id]];
        if ($gen) {
            $generation = Generation::findOne(['id' => (int)$gen, 'model_id' => $carModel->id]);
            if (!$generation) throw new NotFoundHttpException('Поколение не найдено');
            $or[] = ['part_fitment.generation_id' => $generation->id];
            $or[] = ['donor.generation_id' => $generation->id];
        } else {
            $genIds = Generation::find()->where(['model_id' => $carModel->id])->select('id')->column();
            if ($genIds) {
                $or[] = ['part_fitment.generation_id' => $genIds];
                $or[] = ['donor.generation_id' => $genIds];
            }
        }

        $query = Part::find()
            ->alias('part')
            ->joinWith(['fitments', 'donor'])
            ->distinct()
            ->groupBy('part.id')
            ->where(['part.status' => 1, 'part.category_id' => $category->id])
            ->andFilterWhere(['part.subcategory_id' => $subcategory ? $subcategory->id : null])
            ->andWhere($or);

        $countQuery = clone $query;
        $pages = new Pagination(['totalCount' => $countQuery->count(), 'pageSize' => 20]);
        $parts = $query->offset($pages->offset)->limit($pages->limit)
            ->with(['category', 'subcategory', 'photos'])
            ->all();

        return $this->render('category', [
            'brand' => $brandM,
            'carModel' => $carModel,
            'category' => $category,
            'subcategory' => $subcategory,
            'generation' => $generation,
            'generations' => Generation::find()->where(['model_id' => $carModel->id])->all(),
            'parts' => $parts,
            'pages' => $pages,
        ]);
    }

    // /part/<id> — карточка детали
    public function actionPart($id)
    {
        $part = Part::find()
            ->with([
                'category', 'subcategory',
                'donor.brand', 'donor.carModel', 'donor.generation',
                'photos',
                'fitments.carModel.brand', 'fitments.generation',
            ])
            ->where(['part.id' => (int)$id])
            ->one();
        if (!$part) throw new NotFoundHttpException('Деталь не найдена');

        return $this->render('part', ['part' => $part]);
    }

    // Поиск по OEM и описанию
    public function actionSearch($q = '')
    {
        $q = trim((string)$q);
        $parts = [];
        if ($q !== '') {
            $parts = Part::find()
                ->where(['status' => 1])
                ->andWhere(['or', ['like', 'oem', $q], ['like', 'description', $q]])
                ->with(['category', 'subcategory', 'photos'])
                ->limit(100)
                ->all();
        }
        return $this->render('search', ['q' => $q, 'parts' => $parts]);
    }

    private function findBrand(string $slug): Brand
    {
        $b = Brand::findOne(['slug' => $slug]);
        if (!$b) throw new NotFoundHttpException('Марка не найдена');
        return $b;
    }

    private function findCarModel(Brand $brand, string $slug): CarModel
    {
        $m = CarModel::findOne(['brand_id' => $brand->id, 'slug' => $slug]);
        if (!$m) throw new NotFoundHttpException('Модель не найдена');
        return $m;
    }
}
