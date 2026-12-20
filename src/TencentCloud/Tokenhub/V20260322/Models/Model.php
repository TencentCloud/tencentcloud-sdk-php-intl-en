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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Model information
 *
 * @method string getModelName() Obtain <p>Model name.</p>
 * @method void setModelName(string $ModelName) Set <p>Model name.</p>
 * @method string getModelId() Obtain <p>Model ID.</p>
 * @method void setModelId(string $ModelId) Set <p>Model ID.</p>
 * @method array getExtraModelIds() Obtain <p>Model id alias list</p>
 * @method void setExtraModelIds(array $ExtraModelIds) Set <p>Model id alias list</p>
 * @method string getDisplayName() Obtain <p>Model display name.</p>
 * @method void setDisplayName(string $DisplayName) Set <p>Model display name.</p>
 * @method string getDescription() Obtain <p>Model description.</p>
 * @method void setDescription(string $Description) Set <p>Model description.</p>
 * @method string getSummary() Obtain <p>Model overview.</p>
 * @method void setSummary(string $Summary) Set <p>Model overview.</p>
 * @method string getModelType() Obtain <p>Model type. Parameter values: Text, Vision, Multimodal, Speech, Embedding.</p><p>Enumeration values:</p><ul><li>Text: language model</li><li>Vision: vision model</li><li>Multimodal: multimodal model</li></ul>
 * @method void setModelType(string $ModelType) Set <p>Model type. Parameter values: Text, Vision, Multimodal, Speech, Embedding.</p><p>Enumeration values:</p><ul><li>Text: language model</li><li>Vision: vision model</li><li>Multimodal: multimodal model</li></ul>
 * @method string getBrand() Obtain <p>Model brand.</p>
 * @method void setBrand(string $Brand) Set <p>Model brand.</p>
 * @method ModelImage getModelImage() Obtain <p>Model icon.</p>
 * @method void setModelImage(ModelImage $ModelImage) Set <p>Model icon.</p>
 * @method string getProvider() Obtain <p>Model provider.</p>
 * @method void setProvider(string $Provider) Set <p>Model provider.</p>
 * @method string getProviderIntroduction() Obtain <p>Model provider details of markdown native content</p>
 * @method void setProviderIntroduction(string $ProviderIntroduction) Set <p>Model provider details of markdown native content</p>
 * @method string getStatus() Obtain <p>Model status. Value: online, offline.</p><p>Enumeration values:</p><ul><li>online: online</li><li>pre-offline: pre-offline</li><li>discontinued: stop new purchases</li><li>maintenance: maintaining</li></ul>
 * @method void setStatus(string $Status) Set <p>Model status. Value: online, offline.</p><p>Enumeration values:</p><ul><li>online: online</li><li>pre-offline: pre-offline</li><li>discontinued: stop new purchases</li><li>maintenance: maintaining</li></ul>
 * @method array getTags() Obtain <p>Tag list.</p>
 * @method void setTags(array $Tags) Set <p>Tag list.</p>
 * @method array getModelChargingInfo() Obtain <p>Billing information list.</p>
 * @method void setModelChargingInfo(array $ModelChargingInfo) Set <p>Billing information list.</p>
 * @method ModelSpec getModelSpec() Obtain <p>Model specification.</p>
 * @method void setModelSpec(ModelSpec $ModelSpec) Set <p>Model specification.</p>
 * @method string getReleaseAt() Obtain <p>Release time.</p>
 * @method void setReleaseAt(string $ReleaseAt) Set <p>Release time.</p>
 * @method integer getRecommendWeight() Obtain <p>Recommended sequence. A smaller value indicates a higher position.</p>
 * @method void setRecommendWeight(integer $RecommendWeight) Set <p>Recommended sequence. A smaller value indicates a higher position.</p>
 * @method ModelAccessInfo getModelAccessInfo() Obtain <p>Model access information, including the availability configuration of the model in each site and region. If empty, it means no regional information is configured and the model is unavailable.</p>
 * @method void setModelAccessInfo(ModelAccessInfo $ModelAccessInfo) Set <p>Model access information, including the availability configuration of the model in each site and region. If empty, it means no regional information is configured and the model is unavailable.</p>
 * @method ModelFreeTrialInfo getFreeTrialInfo() Obtain <p>Trial package information.</p>
 * @method void setFreeTrialInfo(ModelFreeTrialInfo $FreeTrialInfo) Set <p>Trial package information.</p>
 * @method string getOfflineAt() Obtain <p>Model decommissioning time. When Status=pre-offline, the model decommissioning time will be configured.</p>
 * @method void setOfflineAt(string $OfflineAt) Set <p>Model decommissioning time. When Status=pre-offline, the model decommissioning time will be configured.</p>
 * @method string getDiscontinuedAt() Obtain <p>Cessation of purchase time</p>
 * @method void setDiscontinuedAt(string $DiscontinuedAt) Set <p>Cessation of purchase time</p>
 */
class Model extends AbstractModel
{
    /**
     * @var string <p>Model name.</p>
     */
    public $ModelName;

    /**
     * @var string <p>Model ID.</p>
     */
    public $ModelId;

    /**
     * @var array <p>Model id alias list</p>
     */
    public $ExtraModelIds;

    /**
     * @var string <p>Model display name.</p>
     */
    public $DisplayName;

    /**
     * @var string <p>Model description.</p>
     */
    public $Description;

    /**
     * @var string <p>Model overview.</p>
     */
    public $Summary;

    /**
     * @var string <p>Model type. Parameter values: Text, Vision, Multimodal, Speech, Embedding.</p><p>Enumeration values:</p><ul><li>Text: language model</li><li>Vision: vision model</li><li>Multimodal: multimodal model</li></ul>
     */
    public $ModelType;

    /**
     * @var string <p>Model brand.</p>
     */
    public $Brand;

    /**
     * @var ModelImage <p>Model icon.</p>
     */
    public $ModelImage;

    /**
     * @var string <p>Model provider.</p>
     */
    public $Provider;

    /**
     * @var string <p>Model provider details of markdown native content</p>
     */
    public $ProviderIntroduction;

    /**
     * @var string <p>Model status. Value: online, offline.</p><p>Enumeration values:</p><ul><li>online: online</li><li>pre-offline: pre-offline</li><li>discontinued: stop new purchases</li><li>maintenance: maintaining</li></ul>
     */
    public $Status;

    /**
     * @var array <p>Tag list.</p>
     */
    public $Tags;

    /**
     * @var array <p>Billing information list.</p>
     */
    public $ModelChargingInfo;

    /**
     * @var ModelSpec <p>Model specification.</p>
     */
    public $ModelSpec;

    /**
     * @var string <p>Release time.</p>
     */
    public $ReleaseAt;

    /**
     * @var integer <p>Recommended sequence. A smaller value indicates a higher position.</p>
     */
    public $RecommendWeight;

    /**
     * @var ModelAccessInfo <p>Model access information, including the availability configuration of the model in each site and region. If empty, it means no regional information is configured and the model is unavailable.</p>
     */
    public $ModelAccessInfo;

    /**
     * @var ModelFreeTrialInfo <p>Trial package information.</p>
     */
    public $FreeTrialInfo;

    /**
     * @var string <p>Model decommissioning time. When Status=pre-offline, the model decommissioning time will be configured.</p>
     */
    public $OfflineAt;

    /**
     * @var string <p>Cessation of purchase time</p>
     */
    public $DiscontinuedAt;

    /**
     * @param string $ModelName <p>Model name.</p>
     * @param string $ModelId <p>Model ID.</p>
     * @param array $ExtraModelIds <p>Model id alias list</p>
     * @param string $DisplayName <p>Model display name.</p>
     * @param string $Description <p>Model description.</p>
     * @param string $Summary <p>Model overview.</p>
     * @param string $ModelType <p>Model type. Parameter values: Text, Vision, Multimodal, Speech, Embedding.</p><p>Enumeration values:</p><ul><li>Text: language model</li><li>Vision: vision model</li><li>Multimodal: multimodal model</li></ul>
     * @param string $Brand <p>Model brand.</p>
     * @param ModelImage $ModelImage <p>Model icon.</p>
     * @param string $Provider <p>Model provider.</p>
     * @param string $ProviderIntroduction <p>Model provider details of markdown native content</p>
     * @param string $Status <p>Model status. Value: online, offline.</p><p>Enumeration values:</p><ul><li>online: online</li><li>pre-offline: pre-offline</li><li>discontinued: stop new purchases</li><li>maintenance: maintaining</li></ul>
     * @param array $Tags <p>Tag list.</p>
     * @param array $ModelChargingInfo <p>Billing information list.</p>
     * @param ModelSpec $ModelSpec <p>Model specification.</p>
     * @param string $ReleaseAt <p>Release time.</p>
     * @param integer $RecommendWeight <p>Recommended sequence. A smaller value indicates a higher position.</p>
     * @param ModelAccessInfo $ModelAccessInfo <p>Model access information, including the availability configuration of the model in each site and region. If empty, it means no regional information is configured and the model is unavailable.</p>
     * @param ModelFreeTrialInfo $FreeTrialInfo <p>Trial package information.</p>
     * @param string $OfflineAt <p>Model decommissioning time. When Status=pre-offline, the model decommissioning time will be configured.</p>
     * @param string $DiscontinuedAt <p>Cessation of purchase time</p>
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
        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("ModelId",$param) and $param["ModelId"] !== null) {
            $this->ModelId = $param["ModelId"];
        }

        if (array_key_exists("ExtraModelIds",$param) and $param["ExtraModelIds"] !== null) {
            $this->ExtraModelIds = $param["ExtraModelIds"];
        }

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Summary",$param) and $param["Summary"] !== null) {
            $this->Summary = $param["Summary"];
        }

        if (array_key_exists("ModelType",$param) and $param["ModelType"] !== null) {
            $this->ModelType = $param["ModelType"];
        }

        if (array_key_exists("Brand",$param) and $param["Brand"] !== null) {
            $this->Brand = $param["Brand"];
        }

        if (array_key_exists("ModelImage",$param) and $param["ModelImage"] !== null) {
            $this->ModelImage = new ModelImage();
            $this->ModelImage->deserialize($param["ModelImage"]);
        }

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }

        if (array_key_exists("ProviderIntroduction",$param) and $param["ProviderIntroduction"] !== null) {
            $this->ProviderIntroduction = $param["ProviderIntroduction"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = $param["Tags"];
        }

        if (array_key_exists("ModelChargingInfo",$param) and $param["ModelChargingInfo"] !== null) {
            $this->ModelChargingInfo = [];
            foreach ($param["ModelChargingInfo"] as $key => $value){
                $obj = new ModelChargingInfo();
                $obj->deserialize($value);
                array_push($this->ModelChargingInfo, $obj);
            }
        }

        if (array_key_exists("ModelSpec",$param) and $param["ModelSpec"] !== null) {
            $this->ModelSpec = new ModelSpec();
            $this->ModelSpec->deserialize($param["ModelSpec"]);
        }

        if (array_key_exists("ReleaseAt",$param) and $param["ReleaseAt"] !== null) {
            $this->ReleaseAt = $param["ReleaseAt"];
        }

        if (array_key_exists("RecommendWeight",$param) and $param["RecommendWeight"] !== null) {
            $this->RecommendWeight = $param["RecommendWeight"];
        }

        if (array_key_exists("ModelAccessInfo",$param) and $param["ModelAccessInfo"] !== null) {
            $this->ModelAccessInfo = new ModelAccessInfo();
            $this->ModelAccessInfo->deserialize($param["ModelAccessInfo"]);
        }

        if (array_key_exists("FreeTrialInfo",$param) and $param["FreeTrialInfo"] !== null) {
            $this->FreeTrialInfo = new ModelFreeTrialInfo();
            $this->FreeTrialInfo->deserialize($param["FreeTrialInfo"]);
        }

        if (array_key_exists("OfflineAt",$param) and $param["OfflineAt"] !== null) {
            $this->OfflineAt = $param["OfflineAt"];
        }

        if (array_key_exists("DiscontinuedAt",$param) and $param["DiscontinuedAt"] !== null) {
            $this->DiscontinuedAt = $param["DiscontinuedAt"];
        }
    }
}
