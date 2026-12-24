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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Model access group information.
 *
 * @method string getMagId() Obtain <p>MAG ID</p>
 * @method void setMagId(string $MagId) Set <p>MAG ID</p>
 * @method string getName() Obtain <p>MAG name.</p>
 * @method void setName(string $Name) Set <p>MAG name.</p>
 * @method string getDescription() Obtain <p>MAG description.</p>
 * @method void setDescription(string $Description) Set <p>MAG description.</p>
 * @method array getModelNames() Obtain <p>Model list.</p>
 * @method void setModelNames(array $ModelNames) Set <p>Model list.</p>
 * @method integer getModelCount() Obtain <p>Number of included models.</p>
 * @method void setModelCount(integer $ModelCount) Set <p>Number of included models.</p>
 * @method integer getReferencedByCount() Obtain <p>Number of referenced authorization records.</p>
 * @method void setReferencedByCount(integer $ReferencedByCount) Set <p>Number of referenced authorization records.</p>
 * @method string getCreatedAt() Obtain <p>Creation time.</p>
 * @method void setCreatedAt(string $CreatedAt) Set <p>Creation time.</p>
 * @method string getUpdatedAt() Obtain <p>Modification time.</p>
 * @method void setUpdatedAt(string $UpdatedAt) Set <p>Modification time.</p>
 * @method array getAllowedModels() Obtain <p>Model + provider details.</p>
 * @method void setAllowedModels(array $AllowedModels) Set <p>Model + provider details.</p>
 */
class AIGWMAGInfo extends AbstractModel
{
    /**
     * @var string <p>MAG ID</p>
     */
    public $MagId;

    /**
     * @var string <p>MAG name.</p>
     */
    public $Name;

    /**
     * @var string <p>MAG description.</p>
     */
    public $Description;

    /**
     * @var array <p>Model list.</p>
     */
    public $ModelNames;

    /**
     * @var integer <p>Number of included models.</p>
     */
    public $ModelCount;

    /**
     * @var integer <p>Number of referenced authorization records.</p>
     */
    public $ReferencedByCount;

    /**
     * @var string <p>Creation time.</p>
     */
    public $CreatedAt;

    /**
     * @var string <p>Modification time.</p>
     */
    public $UpdatedAt;

    /**
     * @var array <p>Model + provider details.</p>
     */
    public $AllowedModels;

    /**
     * @param string $MagId <p>MAG ID</p>
     * @param string $Name <p>MAG name.</p>
     * @param string $Description <p>MAG description.</p>
     * @param array $ModelNames <p>Model list.</p>
     * @param integer $ModelCount <p>Number of included models.</p>
     * @param integer $ReferencedByCount <p>Number of referenced authorization records.</p>
     * @param string $CreatedAt <p>Creation time.</p>
     * @param string $UpdatedAt <p>Modification time.</p>
     * @param array $AllowedModels <p>Model + provider details.</p>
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
        if (array_key_exists("MagId",$param) and $param["MagId"] !== null) {
            $this->MagId = $param["MagId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ModelNames",$param) and $param["ModelNames"] !== null) {
            $this->ModelNames = $param["ModelNames"];
        }

        if (array_key_exists("ModelCount",$param) and $param["ModelCount"] !== null) {
            $this->ModelCount = $param["ModelCount"];
        }

        if (array_key_exists("ReferencedByCount",$param) and $param["ReferencedByCount"] !== null) {
            $this->ReferencedByCount = $param["ReferencedByCount"];
        }

        if (array_key_exists("CreatedAt",$param) and $param["CreatedAt"] !== null) {
            $this->CreatedAt = $param["CreatedAt"];
        }

        if (array_key_exists("UpdatedAt",$param) and $param["UpdatedAt"] !== null) {
            $this->UpdatedAt = $param["UpdatedAt"];
        }

        if (array_key_exists("AllowedModels",$param) and $param["AllowedModels"] !== null) {
            $this->AllowedModels = [];
            foreach ($param["AllowedModels"] as $key => $value){
                $obj = new AIGWAllowedModel();
                $obj->deserialize($value);
                array_push($this->AllowedModels, $obj);
            }
        }
    }
}
