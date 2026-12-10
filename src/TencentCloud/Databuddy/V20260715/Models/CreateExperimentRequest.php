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
 * CreateExperiment request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID (required), which can be obtained through the ListWorkspaces API.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID (required), which can be obtained through the ListWorkspaces API.</p>
 * @method string getName() Obtain <p>Experiment name (required), unique within the same workspace</p>
 * @method void setName(string $Name) Set <p>Experiment name (required), unique within the same workspace</p>
 * @method string getType() Obtain <p>Experiment type (required). Valid values: MACHINE_LEARNING (machine learning) / CLASSIFICATION (classification) / REGRESSION (regression) / FORECASTING (time series forecasting) / AGENT (agent). If any other value is passed, InvalidParameter.ExperimentTypeInvalid will be returned.</p>
 * @method void setType(string $Type) Set <p>Experiment type (required). Valid values: MACHINE_LEARNING (machine learning) / CLASSIFICATION (classification) / REGRESSION (regression) / FORECASTING (time series forecasting) / AGENT (agent). If any other value is passed, InvalidParameter.ExperimentTypeInvalid will be returned.</p>
 * @method string getDescription() Obtain <p>Experiment description (optional). Recommended length: no more than 1024 characters.</p>
 * @method void setDescription(string $Description) Set <p>Experiment description (optional). Recommended length: no more than 1024 characters.</p>
 * @method string getStudioId() Obtain <p>Folder node ID in the Studio directory tree, that is, the directory node where the experiment is located. It can be obtained through the ListFiles API.</p>
 * @method void setStudioId(string $StudioId) Set <p>Folder node ID in the Studio directory tree, that is, the directory node where the experiment is located. It can be obtained through the ListFiles API.</p>
 * @method array getTags() Obtain <p>List of experiment tags (optional). Both keys and values are strings.</p>
 * @method void setTags(array $Tags) Set <p>List of experiment tags (optional). Both keys and values are strings.</p>
 * @method AutoMlConf getAutoMlConf() Obtain <p>AutoML configuration (optional, required only when Type is CLASSIFICATION/REGRESSION/FORECASTING), including evaluation metrics, search space, maximum runtime/trials/concurrency, etc.</p>
 * @method void setAutoMlConf(AutoMlConf $AutoMlConf) Set <p>AutoML configuration (optional, required only when Type is CLASSIFICATION/REGRESSION/FORECASTING), including evaluation metrics, search space, maximum runtime/trials/concurrency, etc.</p>
 * @method TrainingData getTrainingData() Obtain <p>Training data configuration (optional, required only for AutoML experiments), specifying the training data table (in the Catalog.Schema.Table format) and the target label column.</p>
 * @method void setTrainingData(TrainingData $TrainingData) Set <p>Training data configuration (optional, required only for AutoML experiments), specifying the training data table (in the Catalog.Schema.Table format) and the target label column.</p>
 * @method string getResourceGroupId() Obtain <p>Compute resource group ID (optional), specifying the compute resources used for experiment running. It can be obtained through the ListComputeResourceOptions API.</p>
 * @method void setResourceGroupId(string $ResourceGroupId) Set <p>Compute resource group ID (optional), specifying the compute resources used for experiment running. It can be obtained through the ListComputeResourceOptions API.</p>
 */
class CreateExperimentRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID (required), which can be obtained through the ListWorkspaces API.</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>Experiment name (required), unique within the same workspace</p>
     */
    public $Name;

    /**
     * @var string <p>Experiment type (required). Valid values: MACHINE_LEARNING (machine learning) / CLASSIFICATION (classification) / REGRESSION (regression) / FORECASTING (time series forecasting) / AGENT (agent). If any other value is passed, InvalidParameter.ExperimentTypeInvalid will be returned.</p>
     */
    public $Type;

    /**
     * @var string <p>Experiment description (optional). Recommended length: no more than 1024 characters.</p>
     */
    public $Description;

    /**
     * @var string <p>Folder node ID in the Studio directory tree, that is, the directory node where the experiment is located. It can be obtained through the ListFiles API.</p>
     */
    public $StudioId;

    /**
     * @var array <p>List of experiment tags (optional). Both keys and values are strings.</p>
     */
    public $Tags;

    /**
     * @var AutoMlConf <p>AutoML configuration (optional, required only when Type is CLASSIFICATION/REGRESSION/FORECASTING), including evaluation metrics, search space, maximum runtime/trials/concurrency, etc.</p>
     */
    public $AutoMlConf;

    /**
     * @var TrainingData <p>Training data configuration (optional, required only for AutoML experiments), specifying the training data table (in the Catalog.Schema.Table format) and the target label column.</p>
     */
    public $TrainingData;

    /**
     * @var string <p>Compute resource group ID (optional), specifying the compute resources used for experiment running. It can be obtained through the ListComputeResourceOptions API.</p>
     */
    public $ResourceGroupId;

    /**
     * @param string $WorkspaceId <p>Workspace ID (required), which can be obtained through the ListWorkspaces API.</p>
     * @param string $Name <p>Experiment name (required), unique within the same workspace</p>
     * @param string $Type <p>Experiment type (required). Valid values: MACHINE_LEARNING (machine learning) / CLASSIFICATION (classification) / REGRESSION (regression) / FORECASTING (time series forecasting) / AGENT (agent). If any other value is passed, InvalidParameter.ExperimentTypeInvalid will be returned.</p>
     * @param string $Description <p>Experiment description (optional). Recommended length: no more than 1024 characters.</p>
     * @param string $StudioId <p>Folder node ID in the Studio directory tree, that is, the directory node where the experiment is located. It can be obtained through the ListFiles API.</p>
     * @param array $Tags <p>List of experiment tags (optional). Both keys and values are strings.</p>
     * @param AutoMlConf $AutoMlConf <p>AutoML configuration (optional, required only when Type is CLASSIFICATION/REGRESSION/FORECASTING), including evaluation metrics, search space, maximum runtime/trials/concurrency, etc.</p>
     * @param TrainingData $TrainingData <p>Training data configuration (optional, required only for AutoML experiments), specifying the training data table (in the Catalog.Schema.Table format) and the target label column.</p>
     * @param string $ResourceGroupId <p>Compute resource group ID (optional), specifying the compute resources used for experiment running. It can be obtained through the ListComputeResourceOptions API.</p>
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
        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("StudioId",$param) and $param["StudioId"] !== null) {
            $this->StudioId = $param["StudioId"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new ExperimentTag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("AutoMlConf",$param) and $param["AutoMlConf"] !== null) {
            $this->AutoMlConf = new AutoMlConf();
            $this->AutoMlConf->deserialize($param["AutoMlConf"]);
        }

        if (array_key_exists("TrainingData",$param) and $param["TrainingData"] !== null) {
            $this->TrainingData = new TrainingData();
            $this->TrainingData->deserialize($param["TrainingData"]);
        }

        if (array_key_exists("ResourceGroupId",$param) and $param["ResourceGroupId"] !== null) {
            $this->ResourceGroupId = $param["ResourceGroupId"];
        }
    }
}
