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
 * DescribeAIGWLLMModelBillingCatalogs request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method string getProvider() Obtain <p>Provider type. The maximum length is 64 characters.</p>
 * @method void setProvider(string $Provider) Set <p>Provider type. The maximum length is 64 characters.</p>
 * @method array getSceneTypes() Obtain <p>Up to 6 items: Embedding / Rerank / Video / ASR / TTS / Image.</p>
 * @method void setSceneTypes(array $SceneTypes) Set <p>Up to 6 items: Embedding / Rerank / Video / ASR / TTS / Image.</p>
 * @method string getCatalogId() Obtain <p>Filters by catalog ID. The maximum length is 64 characters. The new ID is a 32-bit UUID without hyphens.</p>
 * @method void setCatalogId(string $CatalogId) Set <p>Filters by catalog ID. The maximum length is 64 characters. The new ID is a 32-bit UUID without hyphens.</p>
 * @method string getKeyword() Obtain <p>Matches model ID and catalog model display name. The maximum length is 128 characters.</p>
 * @method void setKeyword(string $Keyword) Set <p>Matches model ID and catalog model display name. The maximum length is 128 characters.</p>
 * @method integer getLimit() Obtain <p>Number of items per page. Default value: 20. Maximum value: 200.</p>
 * @method void setLimit(integer $Limit) Set <p>Number of items per page. Default value: 20. Maximum value: 200.</p>
 * @method integer getOffset() Obtain <p>Pagination offset. Default value: 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Pagination offset. Default value: 0.</p>
 */
class DescribeAIGWLLMModelBillingCatalogsRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Provider type. The maximum length is 64 characters.</p>
     */
    public $Provider;

    /**
     * @var array <p>Up to 6 items: Embedding / Rerank / Video / ASR / TTS / Image.</p>
     */
    public $SceneTypes;

    /**
     * @var string <p>Filters by catalog ID. The maximum length is 64 characters. The new ID is a 32-bit UUID without hyphens.</p>
     */
    public $CatalogId;

    /**
     * @var string <p>Matches model ID and catalog model display name. The maximum length is 128 characters.</p>
     */
    public $Keyword;

    /**
     * @var integer <p>Number of items per page. Default value: 20. Maximum value: 200.</p>
     */
    public $Limit;

    /**
     * @var integer <p>Pagination offset. Default value: 0.</p>
     */
    public $Offset;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param string $Provider <p>Provider type. The maximum length is 64 characters.</p>
     * @param array $SceneTypes <p>Up to 6 items: Embedding / Rerank / Video / ASR / TTS / Image.</p>
     * @param string $CatalogId <p>Filters by catalog ID. The maximum length is 64 characters. The new ID is a 32-bit UUID without hyphens.</p>
     * @param string $Keyword <p>Matches model ID and catalog model display name. The maximum length is 128 characters.</p>
     * @param integer $Limit <p>Number of items per page. Default value: 20. Maximum value: 200.</p>
     * @param integer $Offset <p>Pagination offset. Default value: 0.</p>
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

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }

        if (array_key_exists("SceneTypes",$param) and $param["SceneTypes"] !== null) {
            $this->SceneTypes = $param["SceneTypes"];
        }

        if (array_key_exists("CatalogId",$param) and $param["CatalogId"] !== null) {
            $this->CatalogId = $param["CatalogId"];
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
    }
}
