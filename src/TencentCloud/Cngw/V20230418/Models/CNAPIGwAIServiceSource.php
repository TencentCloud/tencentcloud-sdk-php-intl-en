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
 * AI service source.
 *
 * @method string getSourceName() Obtain <p>Service source.</p>
 * @method void setSourceName(string $SourceName) Set <p>Service source.</p>
 * @method string getSourceId() Obtain <p>Service ID.</p>
 * @method void setSourceId(string $SourceId) Set <p>Service ID.</p>
 * @method string getSourceType() Obtain <p>Source type.</p>
 * @method void setSourceType(string $SourceType) Set <p>Source type.</p>
 * @method string getSourceProduct() Obtain <p>Source product.</p>
 * @method void setSourceProduct(string $SourceProduct) Set <p>Source product.</p>
 * @method CNAPIGwAIServiceSourceInfo getSourceInfo() Obtain <p>Source configuration information.</p>
 * @method void setSourceInfo(CNAPIGwAIServiceSourceInfo $SourceInfo) Set <p>Source configuration information.</p>
 * @method string getDescription() Obtain <p>Description.</p>
 * @method void setDescription(string $Description) Set <p>Description.</p>
 * @method string getCreateTime() Obtain <p>Creation time.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time.</p>
 * @method string getUpdateTime() Obtain <p>Update time.</p>
 * @method void setUpdateTime(string $UpdateTime) Set <p>Update time.</p>
 * @method string getProbeVersion() Obtain <p>Connection detection version.</p>
 * @method void setProbeVersion(string $ProbeVersion) Set <p>Connection detection version.</p>
 */
class CNAPIGwAIServiceSource extends AbstractModel
{
    /**
     * @var string <p>Service source.</p>
     */
    public $SourceName;

    /**
     * @var string <p>Service ID.</p>
     */
    public $SourceId;

    /**
     * @var string <p>Source type.</p>
     */
    public $SourceType;

    /**
     * @var string <p>Source product.</p>
     */
    public $SourceProduct;

    /**
     * @var CNAPIGwAIServiceSourceInfo <p>Source configuration information.</p>
     */
    public $SourceInfo;

    /**
     * @var string <p>Description.</p>
     */
    public $Description;

    /**
     * @var string <p>Creation time.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Update time.</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>Connection detection version.</p>
     */
    public $ProbeVersion;

    /**
     * @param string $SourceName <p>Service source.</p>
     * @param string $SourceId <p>Service ID.</p>
     * @param string $SourceType <p>Source type.</p>
     * @param string $SourceProduct <p>Source product.</p>
     * @param CNAPIGwAIServiceSourceInfo $SourceInfo <p>Source configuration information.</p>
     * @param string $Description <p>Description.</p>
     * @param string $CreateTime <p>Creation time.</p>
     * @param string $UpdateTime <p>Update time.</p>
     * @param string $ProbeVersion <p>Connection detection version.</p>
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
        if (array_key_exists("SourceName",$param) and $param["SourceName"] !== null) {
            $this->SourceName = $param["SourceName"];
        }

        if (array_key_exists("SourceId",$param) and $param["SourceId"] !== null) {
            $this->SourceId = $param["SourceId"];
        }

        if (array_key_exists("SourceType",$param) and $param["SourceType"] !== null) {
            $this->SourceType = $param["SourceType"];
        }

        if (array_key_exists("SourceProduct",$param) and $param["SourceProduct"] !== null) {
            $this->SourceProduct = $param["SourceProduct"];
        }

        if (array_key_exists("SourceInfo",$param) and $param["SourceInfo"] !== null) {
            $this->SourceInfo = new CNAPIGwAIServiceSourceInfo();
            $this->SourceInfo->deserialize($param["SourceInfo"]);
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("ProbeVersion",$param) and $param["ProbeVersion"] !== null) {
            $this->ProbeVersion = $param["ProbeVersion"];
        }
    }
}
