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
 * Node tree.
 *
 * @method array getNodeList() Obtain Node list
 * @method void setNodeList(array $NodeList) Set Node list
 * @method array getEdgeList() Obtain Connection list.
 * @method void setEdgeList(array $EdgeList) Set Connection list.
 */
class NodeTreeVO extends AbstractModel
{
    /**
     * @var array Node list
     */
    public $NodeList;

    /**
     * @var array Connection list.
     */
    public $EdgeList;

    /**
     * @param array $NodeList Node list
     * @param array $EdgeList Connection list.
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
        if (array_key_exists("NodeList",$param) and $param["NodeList"] !== null) {
            $this->NodeList = [];
            foreach ($param["NodeList"] as $key => $value){
                $obj = new NodeVO();
                $obj->deserialize($value);
                array_push($this->NodeList, $obj);
            }
        }

        if (array_key_exists("EdgeList",$param) and $param["EdgeList"] !== null) {
            $this->EdgeList = [];
            foreach ($param["EdgeList"] as $key => $value){
                $obj = new EdgeVO();
                $obj->deserialize($value);
                array_push($this->EdgeList, $obj);
            }
        }
    }
}
