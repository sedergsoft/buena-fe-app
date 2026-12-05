<?php

declare(strict_types=1);

namespace app\controllers\v1;

use yii\rest\Controller;
use yii\web\Response;

final class HealthController extends Controller
{
    public function behaviors(): array
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;
        return $behaviors;
    }

    public function actionIndex(): array
    {
        return [
            'status' => 'ok',
            'application' => 'buena-fe-api',
            'api_version' => 'v1',
        ];
    }
}
