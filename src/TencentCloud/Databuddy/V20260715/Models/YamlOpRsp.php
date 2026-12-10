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
 * YAML operation response.
 *
 * @method boolean getSuccess() Obtain <p>Success.</p>
 * @method void setSuccess(boolean $Success) Set <p>Success.</p>
 * @method string getMessage() Obtain <p>Message.</p>
 * @method void setMessage(string $Message) Set <p>Message.</p>
 * @method YamlSummary getSummary() Obtain <p>Summary.</p>
 * @method void setSummary(YamlSummary $Summary) Set <p>Summary.</p>
 * @method YamlDetail getModel() Obtain <p>Model.</p>
 * @method void setModel(YamlDetail $Model) Set <p>Model.</p>
 * @method array getDimensions() Obtain <p>Dimension.</p>
 * @method void setDimensions(array $Dimensions) Set <p>Dimension.</p>
 * @method array getMetrics() Obtain <p>Metric.</p>
 * @method void setMetrics(array $Metrics) Set <p>Metric.</p>
 * @method array getModels() Obtain <p>List of model operation results (populated when the YAML uses the "models" array syntax; empty when the YAML uses the singular "model" syntax, in which case read "Model"). "model" and "models" are mutually exclusive within the same YAML; multiple "models" can carry "metrics" (associated via "model_ref") / "dimensions" (decoupled from the model).</p>
 * @method void setModels(array $Models) Set <p>List of model operation results (populated when the YAML uses the "models" array syntax; empty when the YAML uses the singular "model" syntax, in which case read "Model"). "model" and "models" are mutually exclusive within the same YAML; multiple "models" can carry "metrics" (associated via "model_ref") / "dimensions" (decoupled from the model).</p>
 * @method array getEntities() Obtain <p>List of entity operation results (populated when the YAML uses the "entities" array syntax; empty when the YAML uses the singular "entity" syntax). "entity" and "entities" are mutually exclusive within the same YAML and will not appear at the same time.</p>
 * @method void setEntities(array $Entities) Set <p>List of entity operation results (populated when the YAML uses the "entities" array syntax; empty when the YAML uses the singular "entity" syntax). "entity" and "entities" are mutually exclusive within the same YAML and will not appear at the same time.</p>
 * @method string getTaskId() Obtain <p>Async task ID (returned when Async=true; 0 for synchronous operations).</p>
 * @method void setTaskId(string $TaskId) Set <p>Async task ID (returned when Async=true; 0 for synchronous operations).</p>
 * @method string getTaskStatus() Obtain <p>Task status: PENDING/RUNNING/SUCCESS/FAILED.</p>
 * @method void setTaskStatus(string $TaskStatus) Set <p>Task status: PENDING/RUNNING/SUCCESS/FAILED.</p>
 * @method string getErrorMessage() Obtain <p>Error summary (non-empty only when the status is FAILED).</p>
 * @method void setErrorMessage(string $ErrorMessage) Set <p>Error summary (non-empty only when the status is FAILED).</p>
 * @method array getSkippedOfflineItems() Obtain <p>Details of objects skipped during Force cascading removal due to reasons such as lack of permissions (design §3.6). The overall status remains Success, but these objects are not removed and are listed here item by item (with readable reasons). This field is populated in both synchronous and equivalent asynchronous responses within budget.</p>
 * @method void setSkippedOfflineItems(array $SkippedOfflineItems) Set <p>Details of objects skipped during Force cascading removal due to reasons such as lack of permissions (design §3.6). The overall status remains Success, but these objects are not removed and are listed here item by item (with readable reasons). This field is populated in both synchronous and equivalent asynchronous responses within budget.</p>
 */
class YamlOpRsp extends AbstractModel
{
    /**
     * @var boolean <p>Success.</p>
     */
    public $Success;

    /**
     * @var string <p>Message.</p>
     */
    public $Message;

    /**
     * @var YamlSummary <p>Summary.</p>
     */
    public $Summary;

    /**
     * @var YamlDetail <p>Model.</p>
     */
    public $Model;

    /**
     * @var array <p>Dimension.</p>
     */
    public $Dimensions;

    /**
     * @var array <p>Metric.</p>
     */
    public $Metrics;

    /**
     * @var array <p>List of model operation results (populated when the YAML uses the "models" array syntax; empty when the YAML uses the singular "model" syntax, in which case read "Model"). "model" and "models" are mutually exclusive within the same YAML; multiple "models" can carry "metrics" (associated via "model_ref") / "dimensions" (decoupled from the model).</p>
     */
    public $Models;

    /**
     * @var array <p>List of entity operation results (populated when the YAML uses the "entities" array syntax; empty when the YAML uses the singular "entity" syntax). "entity" and "entities" are mutually exclusive within the same YAML and will not appear at the same time.</p>
     */
    public $Entities;

    /**
     * @var string <p>Async task ID (returned when Async=true; 0 for synchronous operations).</p>
     */
    public $TaskId;

    /**
     * @var string <p>Task status: PENDING/RUNNING/SUCCESS/FAILED.</p>
     */
    public $TaskStatus;

    /**
     * @var string <p>Error summary (non-empty only when the status is FAILED).</p>
     */
    public $ErrorMessage;

    /**
     * @var array <p>Details of objects skipped during Force cascading removal due to reasons such as lack of permissions (design §3.6). The overall status remains Success, but these objects are not removed and are listed here item by item (with readable reasons). This field is populated in both synchronous and equivalent asynchronous responses within budget.</p>
     */
    public $SkippedOfflineItems;

    /**
     * @param boolean $Success <p>Success.</p>
     * @param string $Message <p>Message.</p>
     * @param YamlSummary $Summary <p>Summary.</p>
     * @param YamlDetail $Model <p>Model.</p>
     * @param array $Dimensions <p>Dimension.</p>
     * @param array $Metrics <p>Metric.</p>
     * @param array $Models <p>List of model operation results (populated when the YAML uses the "models" array syntax; empty when the YAML uses the singular "model" syntax, in which case read "Model"). "model" and "models" are mutually exclusive within the same YAML; multiple "models" can carry "metrics" (associated via "model_ref") / "dimensions" (decoupled from the model).</p>
     * @param array $Entities <p>List of entity operation results (populated when the YAML uses the "entities" array syntax; empty when the YAML uses the singular "entity" syntax). "entity" and "entities" are mutually exclusive within the same YAML and will not appear at the same time.</p>
     * @param string $TaskId <p>Async task ID (returned when Async=true; 0 for synchronous operations).</p>
     * @param string $TaskStatus <p>Task status: PENDING/RUNNING/SUCCESS/FAILED.</p>
     * @param string $ErrorMessage <p>Error summary (non-empty only when the status is FAILED).</p>
     * @param array $SkippedOfflineItems <p>Details of objects skipped during Force cascading removal due to reasons such as lack of permissions (design §3.6). The overall status remains Success, but these objects are not removed and are listed here item by item (with readable reasons). This field is populated in both synchronous and equivalent asynchronous responses within budget.</p>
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
        if (array_key_exists("Success",$param) and $param["Success"] !== null) {
            $this->Success = $param["Success"];
        }

        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }

        if (array_key_exists("Summary",$param) and $param["Summary"] !== null) {
            $this->Summary = new YamlSummary();
            $this->Summary->deserialize($param["Summary"]);
        }

        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = new YamlDetail();
            $this->Model->deserialize($param["Model"]);
        }

        if (array_key_exists("Dimensions",$param) and $param["Dimensions"] !== null) {
            $this->Dimensions = [];
            foreach ($param["Dimensions"] as $key => $value){
                $obj = new YamlDetail();
                $obj->deserialize($value);
                array_push($this->Dimensions, $obj);
            }
        }

        if (array_key_exists("Metrics",$param) and $param["Metrics"] !== null) {
            $this->Metrics = [];
            foreach ($param["Metrics"] as $key => $value){
                $obj = new YamlDetail();
                $obj->deserialize($value);
                array_push($this->Metrics, $obj);
            }
        }

        if (array_key_exists("Models",$param) and $param["Models"] !== null) {
            $this->Models = [];
            foreach ($param["Models"] as $key => $value){
                $obj = new YamlDetail();
                $obj->deserialize($value);
                array_push($this->Models, $obj);
            }
        }

        if (array_key_exists("Entities",$param) and $param["Entities"] !== null) {
            $this->Entities = [];
            foreach ($param["Entities"] as $key => $value){
                $obj = new YamlDetail();
                $obj->deserialize($value);
                array_push($this->Entities, $obj);
            }
        }

        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("TaskStatus",$param) and $param["TaskStatus"] !== null) {
            $this->TaskStatus = $param["TaskStatus"];
        }

        if (array_key_exists("ErrorMessage",$param) and $param["ErrorMessage"] !== null) {
            $this->ErrorMessage = $param["ErrorMessage"];
        }

        if (array_key_exists("SkippedOfflineItems",$param) and $param["SkippedOfflineItems"] !== null) {
            $this->SkippedOfflineItems = [];
            foreach ($param["SkippedOfflineItems"] as $key => $value){
                $obj = new SemanticSkippedOfflineItem();
                $obj->deserialize($value);
                array_push($this->SkippedOfflineItems, $obj);
            }
        }
    }
}
