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
 * Node relationship.
 *
 * @method string getSourceNodeColName() Obtain Source field name.
 * @method void setSourceNodeColName(string $SourceNodeColName) Set Source field name.
 * @method string getTargetNodeColName() Obtain Target field name.
 * @method void setTargetNodeColName(string $TargetNodeColName) Set Target field name.
 * @method string getRelationType() Obtain Relationship type.
 * @method void setRelationType(string $RelationType) Set Relationship type.
 */
class EdgeRelationVO extends AbstractModel
{
    /**
     * @var string Source field name.
     */
    public $SourceNodeColName;

    /**
     * @var string Target field name.
     */
    public $TargetNodeColName;

    /**
     * @var string Relationship type.
     */
    public $RelationType;

    /**
     * @param string $SourceNodeColName Source field name.
     * @param string $TargetNodeColName Target field name.
     * @param string $RelationType Relationship type.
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
        if (array_key_exists("SourceNodeColName",$param) and $param["SourceNodeColName"] !== null) {
            $this->SourceNodeColName = $param["SourceNodeColName"];
        }

        if (array_key_exists("TargetNodeColName",$param) and $param["TargetNodeColName"] !== null) {
            $this->TargetNodeColName = $param["TargetNodeColName"];
        }

        if (array_key_exists("RelationType",$param) and $param["RelationType"] !== null) {
            $this->RelationType = $param["RelationType"];
        }
    }
}
