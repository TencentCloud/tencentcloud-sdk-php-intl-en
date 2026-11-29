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
namespace TencentCloud\Antiddos\V20250903\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DDoS protection instance information.
 *
 * @method string getProtectionId() Obtain <p>ID of the protection instance.</p>
 * @method void setProtectionId(string $ProtectionId) Set <p>ID of the protection instance.</p>
 * @method string getName() Obtain <p>Name of the protection instance.</p>
 * @method void setName(string $Name) Set <p>Name of the protection instance.</p>
 * @method string getProtectionLevel() Obtain <p>Protection level of the protection instance.</p><p>Valid values:</p><ul><li>advanced: Advanced protection;</li><li>ultimate: Ultimate protection.</li></ul>
 * @method void setProtectionLevel(string $ProtectionLevel) Set <p>Protection level of the protection instance.</p><p>Valid values:</p><ul><li>advanced: Advanced protection;</li><li>ultimate: Ultimate protection.</li></ul>
 * @method string getStatus() Obtain <p>Status of the protection instance.</p><p>Valid values:</p><ul><li>protecting: Protecting;</li><li>processing: Processing;</li><li>disabling: Disabling;</li><li>disabled: Disabled.</li></ul>
 * @method void setStatus(string $Status) Set <p>Status of the protection instance.</p><p>Valid values:</p><ul><li>protecting: Protecting;</li><li>processing: Processing;</li><li>disabling: Disabling;</li><li>disabled: Disabled.</li></ul>
 * @method array getTags() Obtain <p>List of resource tags.</p>
 * @method void setTags(array $Tags) Set <p>List of resource tags.</p>
 * @method integer getResourceCount() Obtain <p>Number of protected resources in the protection instance.</p>
 * @method void setResourceCount(integer $ResourceCount) Set <p>Number of protected resources in the protection instance.</p>
 */
class ProtectionInfo extends AbstractModel
{
    /**
     * @var string <p>ID of the protection instance.</p>
     */
    public $ProtectionId;

    /**
     * @var string <p>Name of the protection instance.</p>
     */
    public $Name;

    /**
     * @var string <p>Protection level of the protection instance.</p><p>Valid values:</p><ul><li>advanced: Advanced protection;</li><li>ultimate: Ultimate protection.</li></ul>
     */
    public $ProtectionLevel;

    /**
     * @var string <p>Status of the protection instance.</p><p>Valid values:</p><ul><li>protecting: Protecting;</li><li>processing: Processing;</li><li>disabling: Disabling;</li><li>disabled: Disabled.</li></ul>
     */
    public $Status;

    /**
     * @var array <p>List of resource tags.</p>
     */
    public $Tags;

    /**
     * @var integer <p>Number of protected resources in the protection instance.</p>
     */
    public $ResourceCount;

    /**
     * @param string $ProtectionId <p>ID of the protection instance.</p>
     * @param string $Name <p>Name of the protection instance.</p>
     * @param string $ProtectionLevel <p>Protection level of the protection instance.</p><p>Valid values:</p><ul><li>advanced: Advanced protection;</li><li>ultimate: Ultimate protection.</li></ul>
     * @param string $Status <p>Status of the protection instance.</p><p>Valid values:</p><ul><li>protecting: Protecting;</li><li>processing: Processing;</li><li>disabling: Disabling;</li><li>disabled: Disabled.</li></ul>
     * @param array $Tags <p>List of resource tags.</p>
     * @param integer $ResourceCount <p>Number of protected resources in the protection instance.</p>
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
        if (array_key_exists("ProtectionId",$param) and $param["ProtectionId"] !== null) {
            $this->ProtectionId = $param["ProtectionId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("ProtectionLevel",$param) and $param["ProtectionLevel"] !== null) {
            $this->ProtectionLevel = $param["ProtectionLevel"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new TagInfo();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("ResourceCount",$param) and $param["ResourceCount"] !== null) {
            $this->ResourceCount = $param["ResourceCount"];
        }
    }
}
