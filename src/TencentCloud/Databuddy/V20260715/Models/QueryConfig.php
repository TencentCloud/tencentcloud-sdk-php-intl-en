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
 * SQL script configuration
 *
 * @method string getAdvanceConfig() Obtain <p>Advanced SQL script configuration, base64</p>
 * @method void setAdvanceConfig(string $AdvanceConfig) Set <p>Advanced SQL script configuration, base64</p>
 * @method string getDefaultCatalog() Obtain <p>Default catalog of the SQL script</p>
 * @method void setDefaultCatalog(string $DefaultCatalog) Set <p>Default catalog of the SQL script</p>
 * @method string getDefaultSchema() Obtain <p>Default schema of the SQL script</p>
 * @method void setDefaultSchema(string $DefaultSchema) Set <p>Default schema of the SQL script</p>
 * @method string getExtraParams() Obtain <p>Additional parameters of the SQL script, json string</p>
 * @method void setExtraParams(string $ExtraParams) Set <p>Additional parameters of the SQL script, json string</p>
 * @method string getParams() Obtain <p>SQL script parameter information, json string</p>
 * @method void setParams(string $Params) Set <p>SQL script parameter information, json string</p>
 * @method string getResourceId() Obtain <p>ID of the resource group bound to the SQL script</p>
 * @method void setResourceId(string $ResourceId) Set <p>ID of the resource group bound to the SQL script</p>
 * @method string getSqlSyntax() Obtain <p>SQL script syntax tag</p>
 * @method void setSqlSyntax(string $SqlSyntax) Set <p>SQL script syntax tag</p>
 * @method string getClusterId() Obtain <p>Platform cluster id</p>
 * @method void setClusterId(string $ClusterId) Set <p>Platform cluster id</p>
 * @method string getDefaultCatalogSource() Obtain <p>Source type of the default Catalog, used to distinguish which Catalog system the default Catalog belongs to. Optional. Maximum length: 32. Valid values: METALAKE - TC Catalog (metadata lake Catalog); SETATS - Setats Catalog. If the value is empty/invalid, the backend falls back to METALAKE.</p>
 * @method void setDefaultCatalogSource(string $DefaultCatalogSource) Set <p>Source type of the default Catalog, used to distinguish which Catalog system the default Catalog belongs to. Optional. Maximum length: 32. Valid values: METALAKE - TC Catalog (metadata lake Catalog); SETATS - Setats Catalog. If the value is empty/invalid, the backend falls back to METALAKE.</p>
 */
class QueryConfig extends AbstractModel
{
    /**
     * @var string <p>Advanced SQL script configuration, base64</p>
     */
    public $AdvanceConfig;

    /**
     * @var string <p>Default catalog of the SQL script</p>
     */
    public $DefaultCatalog;

    /**
     * @var string <p>Default schema of the SQL script</p>
     */
    public $DefaultSchema;

    /**
     * @var string <p>Additional parameters of the SQL script, json string</p>
     */
    public $ExtraParams;

    /**
     * @var string <p>SQL script parameter information, json string</p>
     */
    public $Params;

    /**
     * @var string <p>ID of the resource group bound to the SQL script</p>
     */
    public $ResourceId;

    /**
     * @var string <p>SQL script syntax tag</p>
     */
    public $SqlSyntax;

    /**
     * @var string <p>Platform cluster id</p>
     */
    public $ClusterId;

    /**
     * @var string <p>Source type of the default Catalog, used to distinguish which Catalog system the default Catalog belongs to. Optional. Maximum length: 32. Valid values: METALAKE - TC Catalog (metadata lake Catalog); SETATS - Setats Catalog. If the value is empty/invalid, the backend falls back to METALAKE.</p>
     */
    public $DefaultCatalogSource;

    /**
     * @param string $AdvanceConfig <p>Advanced SQL script configuration, base64</p>
     * @param string $DefaultCatalog <p>Default catalog of the SQL script</p>
     * @param string $DefaultSchema <p>Default schema of the SQL script</p>
     * @param string $ExtraParams <p>Additional parameters of the SQL script, json string</p>
     * @param string $Params <p>SQL script parameter information, json string</p>
     * @param string $ResourceId <p>ID of the resource group bound to the SQL script</p>
     * @param string $SqlSyntax <p>SQL script syntax tag</p>
     * @param string $ClusterId <p>Platform cluster id</p>
     * @param string $DefaultCatalogSource <p>Source type of the default Catalog, used to distinguish which Catalog system the default Catalog belongs to. Optional. Maximum length: 32. Valid values: METALAKE - TC Catalog (metadata lake Catalog); SETATS - Setats Catalog. If the value is empty/invalid, the backend falls back to METALAKE.</p>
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
        if (array_key_exists("AdvanceConfig",$param) and $param["AdvanceConfig"] !== null) {
            $this->AdvanceConfig = $param["AdvanceConfig"];
        }

        if (array_key_exists("DefaultCatalog",$param) and $param["DefaultCatalog"] !== null) {
            $this->DefaultCatalog = $param["DefaultCatalog"];
        }

        if (array_key_exists("DefaultSchema",$param) and $param["DefaultSchema"] !== null) {
            $this->DefaultSchema = $param["DefaultSchema"];
        }

        if (array_key_exists("ExtraParams",$param) and $param["ExtraParams"] !== null) {
            $this->ExtraParams = $param["ExtraParams"];
        }

        if (array_key_exists("Params",$param) and $param["Params"] !== null) {
            $this->Params = $param["Params"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("SqlSyntax",$param) and $param["SqlSyntax"] !== null) {
            $this->SqlSyntax = $param["SqlSyntax"];
        }

        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("DefaultCatalogSource",$param) and $param["DefaultCatalogSource"] !== null) {
            $this->DefaultCatalogSource = $param["DefaultCatalogSource"];
        }
    }
}
