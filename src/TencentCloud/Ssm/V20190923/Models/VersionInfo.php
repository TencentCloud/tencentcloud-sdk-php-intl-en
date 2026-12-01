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
namespace TencentCloud\Ssm\V20190923\Models;
use TencentCloud\Common\AbstractModel;

/**
 * List of secret version numbers
 *
 * @method string getVersionId() Obtain <p>Version number</p>
 * @method void setVersionId(string $VersionId) Set <p>Version number</p>
 * @method integer getCreateTime() Obtain <p>Creation time, unix timestamp.</p>
 * @method void setCreateTime(integer $CreateTime) Set <p>Creation time, unix timestamp.</p>
 * @method array getVersionStages() Obtain <p>List of public version tags held by this version, used to view tag targets.</p><p>Custom, cloud product, and Redis/MongoDB secrets return this field in the version list, containing only Stage_Current. An empty array [] is returned when there are no tags.</p>
 * @method void setVersionStages(array $VersionStages) Set <p>List of public version tags held by this version, used to view tag targets.</p><p>Custom, cloud product, and Redis/MongoDB secrets return this field in the version list, containing only Stage_Current. An empty array [] is returned when there are no tags.</p>
 */
class VersionInfo extends AbstractModel
{
    /**
     * @var string <p>Version number</p>
     */
    public $VersionId;

    /**
     * @var integer <p>Creation time, unix timestamp.</p>
     */
    public $CreateTime;

    /**
     * @var array <p>List of public version tags held by this version, used to view tag targets.</p><p>Custom, cloud product, and Redis/MongoDB secrets return this field in the version list, containing only Stage_Current. An empty array [] is returned when there are no tags.</p>
     */
    public $VersionStages;

    /**
     * @param string $VersionId <p>Version number</p>
     * @param integer $CreateTime <p>Creation time, unix timestamp.</p>
     * @param array $VersionStages <p>List of public version tags held by this version, used to view tag targets.</p><p>Custom, cloud product, and Redis/MongoDB secrets return this field in the version list, containing only Stage_Current. An empty array [] is returned when there are no tags.</p>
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
        if (array_key_exists("VersionId",$param) and $param["VersionId"] !== null) {
            $this->VersionId = $param["VersionId"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("VersionStages",$param) and $param["VersionStages"] !== null) {
            $this->VersionStages = $param["VersionStages"];
        }
    }
}
