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
 * Node connection
 *
 * @method string getEdgeId() Obtain Connection ID
 * @method void setEdgeId(string $EdgeId) Set Connection ID
 * @method string getSourceNodeId() Obtain Source node ID
 * @method void setSourceNodeId(string $SourceNodeId) Set Source node ID
 * @method string getSourceHandle() Obtain Source handle
 * @method void setSourceHandle(string $SourceHandle) Set Source handle
 * @method string getTargetNodeId() Obtain Target node ID
 * @method void setTargetNodeId(string $TargetNodeId) Set Target node ID
 * @method string getTargetHandle() Obtain Target handle
 * @method void setTargetHandle(string $TargetHandle) Set Target handle
 * @method array getEdgeRelationList() Obtain Relationship list
 * @method void setEdgeRelationList(array $EdgeRelationList) Set Relationship list
 * @method string getEdgeType() Obtain Connection type
 * @method void setEdgeType(string $EdgeType) Set Connection type
 * @method string getJoinName() Obtain join alias (the value materialized to edge from joins[].name in the YAML model; the ontology relationship join_ref.name is referenced by this. Empty string if not created by YAML or unnamed)
 * @method void setJoinName(string $JoinName) Set join alias (the value materialized to edge from joins[].name in the YAML model; the ontology relationship join_ref.name is referenced by this. Empty string if not created by YAML or unnamed)
 * @method string getJoinDescription() Obtain join description (the value materialized to edge from joins[].description in the YAML model; can be an empty string)
 * @method void setJoinDescription(string $JoinDescription) Set join description (the value materialized to edge from joins[].description in the YAML model; can be an empty string)
 */
class EdgeVO extends AbstractModel
{
    /**
     * @var string Connection ID
     */
    public $EdgeId;

    /**
     * @var string Source node ID
     */
    public $SourceNodeId;

    /**
     * @var string Source handle
     */
    public $SourceHandle;

    /**
     * @var string Target node ID
     */
    public $TargetNodeId;

    /**
     * @var string Target handle
     */
    public $TargetHandle;

    /**
     * @var array Relationship list
     */
    public $EdgeRelationList;

    /**
     * @var string Connection type
     */
    public $EdgeType;

    /**
     * @var string join alias (the value materialized to edge from joins[].name in the YAML model; the ontology relationship join_ref.name is referenced by this. Empty string if not created by YAML or unnamed)
     */
    public $JoinName;

    /**
     * @var string join description (the value materialized to edge from joins[].description in the YAML model; can be an empty string)
     */
    public $JoinDescription;

    /**
     * @param string $EdgeId Connection ID
     * @param string $SourceNodeId Source node ID
     * @param string $SourceHandle Source handle
     * @param string $TargetNodeId Target node ID
     * @param string $TargetHandle Target handle
     * @param array $EdgeRelationList Relationship list
     * @param string $EdgeType Connection type
     * @param string $JoinName join alias (the value materialized to edge from joins[].name in the YAML model; the ontology relationship join_ref.name is referenced by this. Empty string if not created by YAML or unnamed)
     * @param string $JoinDescription join description (the value materialized to edge from joins[].description in the YAML model; can be an empty string)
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
        if (array_key_exists("EdgeId",$param) and $param["EdgeId"] !== null) {
            $this->EdgeId = $param["EdgeId"];
        }

        if (array_key_exists("SourceNodeId",$param) and $param["SourceNodeId"] !== null) {
            $this->SourceNodeId = $param["SourceNodeId"];
        }

        if (array_key_exists("SourceHandle",$param) and $param["SourceHandle"] !== null) {
            $this->SourceHandle = $param["SourceHandle"];
        }

        if (array_key_exists("TargetNodeId",$param) and $param["TargetNodeId"] !== null) {
            $this->TargetNodeId = $param["TargetNodeId"];
        }

        if (array_key_exists("TargetHandle",$param) and $param["TargetHandle"] !== null) {
            $this->TargetHandle = $param["TargetHandle"];
        }

        if (array_key_exists("EdgeRelationList",$param) and $param["EdgeRelationList"] !== null) {
            $this->EdgeRelationList = [];
            foreach ($param["EdgeRelationList"] as $key => $value){
                $obj = new EdgeRelationVO();
                $obj->deserialize($value);
                array_push($this->EdgeRelationList, $obj);
            }
        }

        if (array_key_exists("EdgeType",$param) and $param["EdgeType"] !== null) {
            $this->EdgeType = $param["EdgeType"];
        }

        if (array_key_exists("JoinName",$param) and $param["JoinName"] !== null) {
            $this->JoinName = $param["JoinName"];
        }

        if (array_key_exists("JoinDescription",$param) and $param["JoinDescription"] !== null) {
            $this->JoinDescription = $param["JoinDescription"];
        }
    }
}
