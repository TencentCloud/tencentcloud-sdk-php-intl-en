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
 * Billing catalog of multimodal models that are enabled and supported by the current gateway version.
 *
 * @method string getCatalogId() Obtain Stable catalog ID. The new ID is a 32-bit UUID without hyphens, which is used by the client as the return value.
 * @method void setCatalogId(string $CatalogId) Set Stable catalog ID. The new ID is a 32-bit UUID without hyphens, which is used by the client as the return value.
 * @method integer getCatalogVersion() Obtain Catalog version. Submit it as-is when saving the unit price.
 * @method void setCatalogVersion(integer $CatalogVersion) Set Catalog version. Submit it as-is when saving the unit price.
 * @method string getProvider() Obtain Vendor type identifier.
 * @method void setProvider(string $Provider) Set Vendor type identifier.
 * @method string getModelName() Obtain Model ID.
 * @method void setModelName(string $ModelName) Set Model ID.
 * @method string getDisplayName() Obtain Display name of the model in the catalog.
 * @method void setDisplayName(string $DisplayName) Set Display name of the model in the catalog.
 * @method string getSceneType() Obtain Non-chat scenarios: Embedding / Rerank / Video / ASR / TTS / Image.
 * @method void setSceneType(string $SceneType) Set Non-chat scenarios: Embedding / Rerank / Video / ASR / TTS / Image.
 * @method array getPriceUnits() Obtain Optional array of pricing units. It must be non-empty and contain no duplicate units, and only include adapted units of the same dimension. When creating a unit price, select one PriceUnit to submit.
 * @method void setPriceUnits(array $PriceUnits) Set Optional array of pricing units. It must be non-empty and contain no duplicate units, and only include adapted units of the same dimension. When creating a unit price, select one PriceUnit to submit.
 * @method array getSupportedOperations() Obtain Operation display information. It is not used for billing selection.
 * @method void setSupportedOperations(array $SupportedOperations) Set Operation display information. It is not used for billing selection.
 * @method array getPriceItemDefinitions() Obtain Fixed billable item definition. Unit, Metric, or Conditions are not returned.
 * @method void setPriceItemDefinitions(array $PriceItemDefinitions) Set Fixed billable item definition. Unit, Metric, or Conditions are not returned.
 * @method string getMinGatewayVersion() Obtain Minimum gateway version. For multimodal pricing in this release, the minimum version is 3.9.9.
 * @method void setMinGatewayVersion(string $MinGatewayVersion) Set Minimum gateway version. For multimodal pricing in this release, the minimum version is 3.9.9.
 * @method boolean getAvailable() Obtain Indicates whether the catalog is available. Currently, only available items are returned.
 * @method void setAvailable(boolean $Available) Set Indicates whether the catalog is available. Currently, only available items are returned.
 * @method string getUnavailableReason() Obtain Reason why the catalog is unavailable. Currently, unavailable catalogs are filtered out, so this field is usually omitted.
 * @method void setUnavailableReason(string $UnavailableReason) Set Reason why the catalog is unavailable. Currently, unavailable catalogs are filtered out, so this field is usually omitted.
 */
class AIGWLLMModelBillingCatalog extends AbstractModel
{
    /**
     * @var string Stable catalog ID. The new ID is a 32-bit UUID without hyphens, which is used by the client as the return value.
     */
    public $CatalogId;

    /**
     * @var integer Catalog version. Submit it as-is when saving the unit price.
     */
    public $CatalogVersion;

    /**
     * @var string Vendor type identifier.
     */
    public $Provider;

    /**
     * @var string Model ID.
     */
    public $ModelName;

    /**
     * @var string Display name of the model in the catalog.
     */
    public $DisplayName;

    /**
     * @var string Non-chat scenarios: Embedding / Rerank / Video / ASR / TTS / Image.
     */
    public $SceneType;

    /**
     * @var array Optional array of pricing units. It must be non-empty and contain no duplicate units, and only include adapted units of the same dimension. When creating a unit price, select one PriceUnit to submit.
     */
    public $PriceUnits;

    /**
     * @var array Operation display information. It is not used for billing selection.
     */
    public $SupportedOperations;

    /**
     * @var array Fixed billable item definition. Unit, Metric, or Conditions are not returned.
     */
    public $PriceItemDefinitions;

    /**
     * @var string Minimum gateway version. For multimodal pricing in this release, the minimum version is 3.9.9.
     */
    public $MinGatewayVersion;

    /**
     * @var boolean Indicates whether the catalog is available. Currently, only available items are returned.
     */
    public $Available;

    /**
     * @var string Reason why the catalog is unavailable. Currently, unavailable catalogs are filtered out, so this field is usually omitted.
     */
    public $UnavailableReason;

    /**
     * @param string $CatalogId Stable catalog ID. The new ID is a 32-bit UUID without hyphens, which is used by the client as the return value.
     * @param integer $CatalogVersion Catalog version. Submit it as-is when saving the unit price.
     * @param string $Provider Vendor type identifier.
     * @param string $ModelName Model ID.
     * @param string $DisplayName Display name of the model in the catalog.
     * @param string $SceneType Non-chat scenarios: Embedding / Rerank / Video / ASR / TTS / Image.
     * @param array $PriceUnits Optional array of pricing units. It must be non-empty and contain no duplicate units, and only include adapted units of the same dimension. When creating a unit price, select one PriceUnit to submit.
     * @param array $SupportedOperations Operation display information. It is not used for billing selection.
     * @param array $PriceItemDefinitions Fixed billable item definition. Unit, Metric, or Conditions are not returned.
     * @param string $MinGatewayVersion Minimum gateway version. For multimodal pricing in this release, the minimum version is 3.9.9.
     * @param boolean $Available Indicates whether the catalog is available. Currently, only available items are returned.
     * @param string $UnavailableReason Reason why the catalog is unavailable. Currently, unavailable catalogs are filtered out, so this field is usually omitted.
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
        if (array_key_exists("CatalogId",$param) and $param["CatalogId"] !== null) {
            $this->CatalogId = $param["CatalogId"];
        }

        if (array_key_exists("CatalogVersion",$param) and $param["CatalogVersion"] !== null) {
            $this->CatalogVersion = $param["CatalogVersion"];
        }

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }

        if (array_key_exists("SceneType",$param) and $param["SceneType"] !== null) {
            $this->SceneType = $param["SceneType"];
        }

        if (array_key_exists("PriceUnits",$param) and $param["PriceUnits"] !== null) {
            $this->PriceUnits = $param["PriceUnits"];
        }

        if (array_key_exists("SupportedOperations",$param) and $param["SupportedOperations"] !== null) {
            $this->SupportedOperations = $param["SupportedOperations"];
        }

        if (array_key_exists("PriceItemDefinitions",$param) and $param["PriceItemDefinitions"] !== null) {
            $this->PriceItemDefinitions = [];
            foreach ($param["PriceItemDefinitions"] as $key => $value){
                $obj = new AIGWLLMModelBillingItemDefinition();
                $obj->deserialize($value);
                array_push($this->PriceItemDefinitions, $obj);
            }
        }

        if (array_key_exists("MinGatewayVersion",$param) and $param["MinGatewayVersion"] !== null) {
            $this->MinGatewayVersion = $param["MinGatewayVersion"];
        }

        if (array_key_exists("Available",$param) and $param["Available"] !== null) {
            $this->Available = $param["Available"];
        }

        if (array_key_exists("UnavailableReason",$param) and $param["UnavailableReason"] !== null) {
            $this->UnavailableReason = $param["UnavailableReason"];
        }
    }
}
