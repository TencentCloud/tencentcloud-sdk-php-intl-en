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
 * ExportSemanticModel request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID</p>
 * @method string getSemanticModelId() Obtain <p>Semantic model ID, which can be obtained through the ListSemanticModels API.</p>
 * @method void setSemanticModelId(string $SemanticModelId) Set <p>Semantic model ID, which can be obtained through the ListSemanticModels API.</p>
 * @method string getMetricId() Obtain <p>Metric ID, which can be obtained through the ListMetrics API.</p>
 * @method void setMetricId(string $MetricId) Set <p>Metric ID, which can be obtained through the ListMetrics API.</p>
 * @method string getDimensionId() Obtain <p>Dimension ID, which can be obtained through the ListDimensions API.</p>
 * @method void setDimensionId(string $DimensionId) Set <p>Dimension ID, which can be obtained through the ListDimensions API.</p>
 * @method string getSemanticModelName() Obtain <p>Semantic model name</p>
 * @method void setSemanticModelName(string $SemanticModelName) Set <p>Semantic model name</p>
 * @method string getMetricName() Obtain <p>Metric name</p>
 * @method void setMetricName(string $MetricName) Set <p>Metric name</p>
 * @method string getDimensionName() Obtain <p>Dimension name</p>
 * @method void setDimensionName(string $DimensionName) Set <p>Dimension name</p>
 * @method string getEntityId() Obtain <p>Entity ID, which can be obtained through the ListEntities API of the wedata cloud API. Alternatively, you can pass EntityName (the English name of the entity).</p>
 * @method void setEntityId(string $EntityId) Set <p>Entity ID, which can be obtained through the ListEntities API of the wedata cloud API. Alternatively, you can pass EntityName (the English name of the entity).</p>
 * @method string getEntityName() Obtain <p>Entity name</p>
 * @method void setEntityName(string $EntityName) Set <p>Entity name</p>
 */
class ExportSemanticModelRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>Semantic model ID, which can be obtained through the ListSemanticModels API.</p>
     */
    public $SemanticModelId;

    /**
     * @var string <p>Metric ID, which can be obtained through the ListMetrics API.</p>
     */
    public $MetricId;

    /**
     * @var string <p>Dimension ID, which can be obtained through the ListDimensions API.</p>
     */
    public $DimensionId;

    /**
     * @var string <p>Semantic model name</p>
     */
    public $SemanticModelName;

    /**
     * @var string <p>Metric name</p>
     */
    public $MetricName;

    /**
     * @var string <p>Dimension name</p>
     */
    public $DimensionName;

    /**
     * @var string <p>Entity ID, which can be obtained through the ListEntities API of the wedata cloud API. Alternatively, you can pass EntityName (the English name of the entity).</p>
     */
    public $EntityId;

    /**
     * @var string <p>Entity name</p>
     */
    public $EntityName;

    /**
     * @param string $WorkspaceId <p>Workspace ID</p>
     * @param string $SemanticModelId <p>Semantic model ID, which can be obtained through the ListSemanticModels API.</p>
     * @param string $MetricId <p>Metric ID, which can be obtained through the ListMetrics API.</p>
     * @param string $DimensionId <p>Dimension ID, which can be obtained through the ListDimensions API.</p>
     * @param string $SemanticModelName <p>Semantic model name</p>
     * @param string $MetricName <p>Metric name</p>
     * @param string $DimensionName <p>Dimension name</p>
     * @param string $EntityId <p>Entity ID, which can be obtained through the ListEntities API of the wedata cloud API. Alternatively, you can pass EntityName (the English name of the entity).</p>
     * @param string $EntityName <p>Entity name</p>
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

        if (array_key_exists("SemanticModelId",$param) and $param["SemanticModelId"] !== null) {
            $this->SemanticModelId = $param["SemanticModelId"];
        }

        if (array_key_exists("MetricId",$param) and $param["MetricId"] !== null) {
            $this->MetricId = $param["MetricId"];
        }

        if (array_key_exists("DimensionId",$param) and $param["DimensionId"] !== null) {
            $this->DimensionId = $param["DimensionId"];
        }

        if (array_key_exists("SemanticModelName",$param) and $param["SemanticModelName"] !== null) {
            $this->SemanticModelName = $param["SemanticModelName"];
        }

        if (array_key_exists("MetricName",$param) and $param["MetricName"] !== null) {
            $this->MetricName = $param["MetricName"];
        }

        if (array_key_exists("DimensionName",$param) and $param["DimensionName"] !== null) {
            $this->DimensionName = $param["DimensionName"];
        }

        if (array_key_exists("EntityId",$param) and $param["EntityId"] !== null) {
            $this->EntityId = $param["EntityId"];
        }

        if (array_key_exists("EntityName",$param) and $param["EntityName"] !== null) {
            $this->EntityName = $param["EntityName"];
        }
    }
}
