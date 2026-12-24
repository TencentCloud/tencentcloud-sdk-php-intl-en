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
 * DescribeCloudNativeAPIGatewayLLMModelPriceList request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method array getFilters() Obtain Filtering criteria. Name supports Provider, PriceType, PriceUnit, CustomProviderName, CustomProviderId, and SceneType. SceneType is used only for classification and does not change the unique identity of a price.
 * @method void setFilters(array $Filters) Set Filtering criteria. Name supports Provider, PriceType, PriceUnit, CustomProviderName, CustomProviderId, and SceneType. SceneType is used only for classification and does not change the unique identity of a price.
 * @method string getKeyword() Obtain <p>Fuzzy search by keyword for model service/model provider.</p>
 * @method void setKeyword(string $Keyword) Set <p>Fuzzy search by keyword for model service/model provider.</p>
 * @method integer getLimit() Obtain <p>Pagination query limit.</p>
 * @method void setLimit(integer $Limit) Set <p>Pagination query limit.</p>
 * @method integer getOffset() Obtain <p>Pagination query offset.</p>
 * @method void setOffset(integer $Offset) Set <p>Pagination query offset.</p>
 * @method boolean getOnlyApplicableOfficialPrice() Obtain Indicates whether to return only unit prices to which official prices can be applied. Optional, with no default value set. An explicitly passed value takes precedence over the legacy spelling OnlyAppliableOfficialPrice, including false.
 * @method void setOnlyApplicableOfficialPrice(boolean $OnlyApplicableOfficialPrice) Set Indicates whether to return only unit prices to which official prices can be applied. Optional, with no default value set. An explicitly passed value takes precedence over the legacy spelling OnlyAppliableOfficialPrice, including false.
 */
class DescribeCloudNativeAPIGatewayLLMModelPriceListRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var array Filtering criteria. Name supports Provider, PriceType, PriceUnit, CustomProviderName, CustomProviderId, and SceneType. SceneType is used only for classification and does not change the unique identity of a price.
     */
    public $Filters;

    /**
     * @var string <p>Fuzzy search by keyword for model service/model provider.</p>
     */
    public $Keyword;

    /**
     * @var integer <p>Pagination query limit.</p>
     */
    public $Limit;

    /**
     * @var integer <p>Pagination query offset.</p>
     */
    public $Offset;

    /**
     * @var boolean Indicates whether to return only unit prices to which official prices can be applied. Optional, with no default value set. An explicitly passed value takes precedence over the legacy spelling OnlyAppliableOfficialPrice, including false.
     */
    public $OnlyApplicableOfficialPrice;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param array $Filters Filtering criteria. Name supports Provider, PriceType, PriceUnit, CustomProviderName, CustomProviderId, and SceneType. SceneType is used only for classification and does not change the unique identity of a price.
     * @param string $Keyword <p>Fuzzy search by keyword for model service/model provider.</p>
     * @param integer $Limit <p>Pagination query limit.</p>
     * @param integer $Offset <p>Pagination query offset.</p>
     * @param boolean $OnlyApplicableOfficialPrice Indicates whether to return only unit prices to which official prices can be applied. Optional, with no default value set. An explicitly passed value takes precedence over the legacy spelling OnlyAppliableOfficialPrice, including false.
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Keyword",$param) and $param["Keyword"] !== null) {
            $this->Keyword = $param["Keyword"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("OnlyApplicableOfficialPrice",$param) and $param["OnlyApplicableOfficialPrice"] !== null) {
            $this->OnlyApplicableOfficialPrice = $param["OnlyApplicableOfficialPrice"];
        }
    }
}
