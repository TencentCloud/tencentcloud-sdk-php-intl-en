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
 * Entity type metadata
 *
 * @method string getEntityType() Obtain Entity type. Refer to the return value of ListEntityTypeMetas.
 * @method void setEntityType(string $EntityType) Set Entity type. Refer to the return value of ListEntityTypeMetas.
 * @method string getDisplayName() Obtain Display name
 * @method void setDisplayName(string $DisplayName) Set Display name
 */
class EntityTypeMeta extends AbstractModel
{
    /**
     * @var string Entity type. Refer to the return value of ListEntityTypeMetas.
     */
    public $EntityType;

    /**
     * @var string Display name
     */
    public $DisplayName;

    /**
     * @param string $EntityType Entity type. Refer to the return value of ListEntityTypeMetas.
     * @param string $DisplayName Display name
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
        if (array_key_exists("EntityType",$param) and $param["EntityType"] !== null) {
            $this->EntityType = $param["EntityType"];
        }

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }
    }
}
