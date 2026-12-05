<?php

declare(strict_types=1);

namespace app\\controllers\\v1;

use yii\\data\\ActiveDataProvider;
use yii\\rest\\ActiveController;
use yii\\web\\NotFoundHttpException;

/**
 * Read-only base controller for public catalogue content.
 * Draft and archived records are never exposed by public endpoints.
 */
abstract class PublishedContentController extends ActiveController
{
    /** @var list<string> */
    protected array $searchableFields = [];

    public function actions(): array
    {
        $actions = parent::actions();
        unset($actions['create'], $actions['update'], $actions['delete'], $actions['options']);

        return $actions;
    }

    public function prepareDataProvider(): ActiveDataProvider
    {
        $query = $this->modelClass::find()->where(['status' => 'published']);

        $search = trim((string) \Yii::$app->request->get('q', ''));
        if ($search !== '' && $this->searchableFields !== []) {
            $orConditions = ['or'];
            foreach ($this->searchableFields as $field) {
                $orConditions[] = ['like', $field, $search];
            }
            $query->andWhere($orConditions);
        }

        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => min(max((int) \Yii::$app->request->get('per-page', 20), 1), 100),
                'pageSizeLimit' => [1, 100],
            ],
            'sort' => [
                'defaultOrder' => $this->defaultSort(),
                'attributes' => $this->sortableAttributes(),
            ],
        ]);
    }

    protected function findModel($id)
    {
        $modelClass = $this->modelClass;
        $model = $modelClass::find()
            ->where(['id' => $id, 'status' => 'published'])
            ->one();

        if ($model === null) {
            throw new NotFoundHttpException('The requested content was not found.');
        }

        return $model;
    }

    /** @return array<string, int> */
    protected function defaultSort(): array
    {
        return ['id' => SORT_DESC];
    }

    /** @return list<string> */
    protected function sortableAttributes(): array
    {
        return ['id'];
    }
}
