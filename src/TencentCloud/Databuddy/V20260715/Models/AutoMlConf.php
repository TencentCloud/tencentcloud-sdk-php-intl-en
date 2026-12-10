<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * AutoML configuration.
 *
 * @method string getEvaluationMetric() Obtain Evaluation metrics: acc/auc/f1/mse/mae/rmse.
 * @method void setEvaluationMetric(string $EvaluationMetric) Set Evaluation metrics: acc/auc/f1/mse/mae/rmse.
 * @method array getSearchSpace() Obtain List of search spaces.
 * @method void setSearchSpace(array $SearchSpace) Set List of search spaces.
 * @method integer getMaxRuntimeMinutes() Obtain Maximum runtime in minutes. Default value: 60.
 * @method void setMaxRuntimeMinutes(integer $MaxRuntimeMinutes) Set Maximum runtime in minutes. Default value: 60.
 * @method integer getMaxRunCount() Obtain Maximum number of runs. Default value: 100.
 * @method void setMaxRunCount(integer $MaxRunCount) Set Maximum number of runs. Default value: 100.
 * @method integer getMaxConcurrency() Obtain Maximum concurrent runs. Default value: 1. Maximum value: 100.
 * @method void setMaxConcurrency(integer $MaxConcurrency) Set Maximum concurrent runs. Default value: 1. Maximum value: 100.
 */
class AutoMlConf extends AbstractModel
{
    /**
     * @var string Evaluation metrics: acc/auc/f1/mse/mae/rmse.
     */
    public $EvaluationMetric;

    /**
     * @var array List of search spaces.
     */
    public $SearchSpace;

    /**
     * @var integer Maximum runtime in minutes. Default value: 60.
     */
    public $MaxRuntimeMinutes;

    /**
     * @var integer Maximum number of runs. Default value: 100.
     */
    public $MaxRunCount;

    /**
     * @var integer Maximum concurrent runs. Default value: 1. Maximum value: 100.
     */
    public $MaxConcurrency;

    /**
     * @param string $EvaluationMetric Evaluation metrics: acc/auc/f1/mse/mae/rmse.
     * @param array $SearchSpace List of search spaces.
     * @param integer $MaxRuntimeMinutes Maximum runtime in minutes. Default value: 60.
     * @param integer $MaxRunCount Maximum number of runs. Default value: 100.
     * @param integer $MaxConcurrency Maximum concurrent runs. Default value: 1. Maximum value: 100.
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("EvaluationMetric",$param) and $param["EvaluationMetric"] !== null) {
            $this->EvaluationMetric = $param["EvaluationMetric"];
        }

        if (array_key_exists("SearchSpace",$param) and $param["SearchSpace"] !== null) {
            $this->SearchSpace = $param["SearchSpace"];
        }

        if (array_key_exists("MaxRuntimeMinutes",$param) and $param["MaxRuntimeMinutes"] !== null) {
            $this->MaxRuntimeMinutes = $param["MaxRuntimeMinutes"];
        }

        if (array_key_exists("MaxRunCount",$param) and $param["MaxRunCount"] !== null) {
            $this->MaxRunCount = $param["MaxRunCount"];
        }

        if (array_key_exists("MaxConcurrency",$param) and $param["MaxConcurrency"] !== null) {
            $this->MaxConcurrency = $param["MaxConcurrency"];
        }
    }
}
