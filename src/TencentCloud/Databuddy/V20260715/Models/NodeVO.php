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
 * Node.
 *
 * @method string getNodeId() Obtain Node ID.
 * @method void setNodeId(string $NodeId) Set Node ID.
 * @method string getNodeType() Obtain Node type.
 * @method void setNodeType(string $NodeType) Set Node type.
 * @method string getPosition() Obtain Node coordinate.
 * @method void setPosition(string $Position) Set Node coordinate.
 * @method NodeDataVO getNodeData() Obtain Node data.
 * @method void setNodeData(NodeDataVO $NodeData) Set Node data.
 */
class NodeVO extends AbstractModel
{
    /**
     * @var string Node ID.
     */
    public $NodeId;

    /**
     * @var string Node type.
     */
    public $NodeType;

    /**
     * @var string Node coordinate.
     */
    public $Position;

    /**
     * @var NodeDataVO Node data.
     */
    public $NodeData;

    /**
     * @param string $NodeId Node ID.
     * @param string $NodeType Node type.
     * @param string $Position Node coordinate.
     * @param NodeDataVO $NodeData Node data.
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
        if (array_key_exists("NodeId",$param) and $param["NodeId"] !== null) {
            $this->NodeId = $param["NodeId"];
        }

        if (array_key_exists("NodeType",$param) and $param["NodeType"] !== null) {
            $this->NodeType = $param["NodeType"];
        }

        if (array_key_exists("Position",$param) and $param["Position"] !== null) {
            $this->Position = $param["Position"];
        }

        if (array_key_exists("NodeData",$param) and $param["NodeData"] !== null) {
            $this->NodeData = new NodeDataVO();
            $this->NodeData->deserialize($param["NodeData"]);
        }
    }
}
