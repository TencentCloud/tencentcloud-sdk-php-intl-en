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
 * Resource binding input parameter item. Only ResourceType and ResourceId need to be passed. Supported types: TABLE, SEMANTIC_MODEL, ENTITY, and LOGICAL_VIEW. The backend validates the format by type and queries the corresponding upstream resource.
 *
 * @method string getResourceType() Obtain <p>Resource type enumeration: TABLE=data table; SEMANTIC_MODEL=metric model; ENTITY=ontology entity; LOGICAL_VIEW=logical view. Other values return InvalidParameter.InvalidParameter.</p>
 * @method void setResourceType(string $ResourceType) Set <p>Resource type enumeration: TABLE=data table; SEMANTIC_MODEL=metric model; ENTITY=ontology entity; LOGICAL_VIEW=logical view. Other values return InvalidParameter.InvalidParameter.</p>
 * @method string getResourceId() Obtain <p>Stable unique identifier of the resource. For TABLE, it is the three-part full name in the format catalog.schema.table. For SEMANTIC_MODEL, it is the metric model ID string. For ENTITY, it is the entity name, for example, order_entity. For LOGICAL_VIEW, it is the int64 string form of the logical view ID.</p>
 * @method void setResourceId(string $ResourceId) Set <p>Stable unique identifier of the resource. For TABLE, it is the three-part full name in the format catalog.schema.table. For SEMANTIC_MODEL, it is the metric model ID string. For ENTITY, it is the entity name, for example, order_entity. For LOGICAL_VIEW, it is the int64 string form of the logical view ID.</p>
 * @method string getConnectionId() Obtain <p>Data source id for directly connected TABLE type data. This field is empty for non-directly connected TABLE.</p>
 * @method void setConnectionId(string $ConnectionId) Set <p>Data source id for directly connected TABLE type data. This field is empty for non-directly connected TABLE.</p>
 * @method boolean getIsExternal() Obtain <p>Indicates whether the data is external (federated/directly connected) - Table-specific.</p>
 * @method void setIsExternal(boolean $IsExternal) Set <p>Indicates whether the data is external (federated/directly connected) - Table-specific.</p>
 * @method string getCatalogSource() Obtain <p>Data catalog source. METALAKE (professional edition tclake) / CONNECTION (analysis edition Linked Catalog) / SETATS (Setats metadata).</p>
 * @method void setCatalogSource(string $CatalogSource) Set <p>Data catalog source. METALAKE (professional edition tclake) / CONNECTION (analysis edition Linked Catalog) / SETATS (Setats metadata).</p>
 */
class AnalysisSpaceResourceItem extends AbstractModel
{
    /**
     * @var string <p>Resource type enumeration: TABLE=data table; SEMANTIC_MODEL=metric model; ENTITY=ontology entity; LOGICAL_VIEW=logical view. Other values return InvalidParameter.InvalidParameter.</p>
     */
    public $ResourceType;

    /**
     * @var string <p>Stable unique identifier of the resource. For TABLE, it is the three-part full name in the format catalog.schema.table. For SEMANTIC_MODEL, it is the metric model ID string. For ENTITY, it is the entity name, for example, order_entity. For LOGICAL_VIEW, it is the int64 string form of the logical view ID.</p>
     */
    public $ResourceId;

    /**
     * @var string <p>Data source id for directly connected TABLE type data. This field is empty for non-directly connected TABLE.</p>
     */
    public $ConnectionId;

    /**
     * @var boolean <p>Indicates whether the data is external (federated/directly connected) - Table-specific.</p>
     */
    public $IsExternal;

    /**
     * @var string <p>Data catalog source. METALAKE (professional edition tclake) / CONNECTION (analysis edition Linked Catalog) / SETATS (Setats metadata).</p>
     */
    public $CatalogSource;

    /**
     * @param string $ResourceType <p>Resource type enumeration: TABLE=data table; SEMANTIC_MODEL=metric model; ENTITY=ontology entity; LOGICAL_VIEW=logical view. Other values return InvalidParameter.InvalidParameter.</p>
     * @param string $ResourceId <p>Stable unique identifier of the resource. For TABLE, it is the three-part full name in the format catalog.schema.table. For SEMANTIC_MODEL, it is the metric model ID string. For ENTITY, it is the entity name, for example, order_entity. For LOGICAL_VIEW, it is the int64 string form of the logical view ID.</p>
     * @param string $ConnectionId <p>Data source id for directly connected TABLE type data. This field is empty for non-directly connected TABLE.</p>
     * @param boolean $IsExternal <p>Indicates whether the data is external (federated/directly connected) - Table-specific.</p>
     * @param string $CatalogSource <p>Data catalog source. METALAKE (professional edition tclake) / CONNECTION (analysis edition Linked Catalog) / SETATS (Setats metadata).</p>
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
        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("ConnectionId",$param) and $param["ConnectionId"] !== null) {
            $this->ConnectionId = $param["ConnectionId"];
        }

        if (array_key_exists("IsExternal",$param) and $param["IsExternal"] !== null) {
            $this->IsExternal = $param["IsExternal"];
        }

        if (array_key_exists("CatalogSource",$param) and $param["CatalogSource"] !== null) {
            $this->CatalogSource = $param["CatalogSource"];
        }
    }
}
