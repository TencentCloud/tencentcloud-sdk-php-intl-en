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
 * API key details
 *
 * @method string getApiKeyId() Obtain API Key ID.
 * @method void setApiKeyId(string $ApiKeyId) Set API Key ID.
 * @method string getName() Obtain Name
 * @method void setName(string $Name) Set Name
 * @method string getApiKey() Obtain API key value. The API returns a masked value.
 * @method void setApiKey(string $ApiKey) Set API key value. The API returns a masked value.
 * @method string getRemark() Obtain Remarks.
 * @method void setRemark(string $Remark) Set Remarks.
 * @method string getPlatform() Obtain Platform type. Currently supported value: maas
 * @method void setPlatform(string $Platform) Set Platform type. Currently supported value: maas
 * @method string getUin() Obtain Root account.
 * @method void setUin(string $Uin) Set Root account.
 * @method string getSubUin() Obtain Sub-account.
 * @method void setSubUin(string $SubUin) Set Sub-account.
 * @method string getStatus() Obtain Status. Valid values: enable, disable.
 * @method void setStatus(string $Status) Set Status. Valid values: enable, disable.
 * @method string getBindType() Obtain Binding type. Valid values: all (all models and services), model_all_endpoint_custom (all models + custom services), model_custom_endpoint_all (custom models + all services), model_custom_endpoint_custom (custom models + custom services).
 * @method void setBindType(string $BindType) Set Binding type. Valid values: all (all models and services), model_all_endpoint_custom (all models + custom services), model_custom_endpoint_all (custom models + all services), model_custom_endpoint_custom (custom models + custom services).
 * @method string getCreateTime() Obtain Creation time. Format: YYYY-MM-DD HH:mm:ss.
 * @method void setCreateTime(string $CreateTime) Set Creation time. Format: YYYY-MM-DD HH:mm:ss.
 * @method string getUpdateTime() Obtain Update time. Format: YYYY-MM-DD HH:mm:ss.
 * @method void setUpdateTime(string $UpdateTime) Set Update time. Format: YYYY-MM-DD HH:mm:ss.
 * @method string getAppId() Obtain Application ID.
 * @method void setAppId(string $AppId) Set Application ID.
 * @method boolean getEditable() Obtain Whether it is editable. true means editable, false means non-editable.
 * @method void setEditable(boolean $Editable) Set Whether it is editable. true means editable, false means non-editable.
 * @method array getBindingItems() Obtain List of bound resources. Distinguishes between endpoint and model types.
 * @method void setBindingItems(array $BindingItems) Set List of bound resources. Distinguishes between endpoint and model types.
 * @method array getIpWhitelist() Obtain IP allowlist. IPv4 and CIDR formats are supported. An empty array indicates no IP restriction.
 * @method void setIpWhitelist(array $IpWhitelist) Set IP allowlist. IPv4 and CIDR formats are supported. An empty array indicates no IP restriction.
 * @method string getCreator() Obtain When Platform is maas, this field is empty.
 * @method void setCreator(string $Creator) Set When Platform is maas, this field is empty.
 * @method array getQuotaSet() Obtain Token quota information in multiple dimensions. This field is not returned if no quota is configured.
 * @method void setQuotaSet(array $QuotaSet) Set Token quota information in multiple dimensions. This field is not returned if no quota is configured.
 * @method string getQuotaStatus() Obtain Token quota status. An empty string means no quota package is configured. `active` means configured and currently available. `inactive` means configured but quota exhausted.
 * @method void setQuotaStatus(string $QuotaStatus) Set Token quota status. An empty string means no quota package is configured. `active` means configured and currently available. `inactive` means configured but quota exhausted.
 */
class ApiKeyDetail extends AbstractModel
{
    /**
     * @var string API Key ID.
     */
    public $ApiKeyId;

    /**
     * @var string Name
     */
    public $Name;

    /**
     * @var string API key value. The API returns a masked value.
     */
    public $ApiKey;

    /**
     * @var string Remarks.
     */
    public $Remark;

    /**
     * @var string Platform type. Currently supported value: maas
     */
    public $Platform;

    /**
     * @var string Root account.
     */
    public $Uin;

    /**
     * @var string Sub-account.
     */
    public $SubUin;

    /**
     * @var string Status. Valid values: enable, disable.
     */
    public $Status;

    /**
     * @var string Binding type. Valid values: all (all models and services), model_all_endpoint_custom (all models + custom services), model_custom_endpoint_all (custom models + all services), model_custom_endpoint_custom (custom models + custom services).
     */
    public $BindType;

    /**
     * @var string Creation time. Format: YYYY-MM-DD HH:mm:ss.
     */
    public $CreateTime;

    /**
     * @var string Update time. Format: YYYY-MM-DD HH:mm:ss.
     */
    public $UpdateTime;

    /**
     * @var string Application ID.
     */
    public $AppId;

    /**
     * @var boolean Whether it is editable. true means editable, false means non-editable.
     */
    public $Editable;

    /**
     * @var array List of bound resources. Distinguishes between endpoint and model types.
     */
    public $BindingItems;

    /**
     * @var array IP allowlist. IPv4 and CIDR formats are supported. An empty array indicates no IP restriction.
     */
    public $IpWhitelist;

    /**
     * @var string When Platform is maas, this field is empty.
     */
    public $Creator;

    /**
     * @var array Token quota information in multiple dimensions. This field is not returned if no quota is configured.
     */
    public $QuotaSet;

    /**
     * @var string Token quota status. An empty string means no quota package is configured. `active` means configured and currently available. `inactive` means configured but quota exhausted.
     */
    public $QuotaStatus;

    /**
     * @param string $ApiKeyId API Key ID.
     * @param string $Name Name
     * @param string $ApiKey API key value. The API returns a masked value.
     * @param string $Remark Remarks.
     * @param string $Platform Platform type. Currently supported value: maas
     * @param string $Uin Root account.
     * @param string $SubUin Sub-account.
     * @param string $Status Status. Valid values: enable, disable.
     * @param string $BindType Binding type. Valid values: all (all models and services), model_all_endpoint_custom (all models + custom services), model_custom_endpoint_all (custom models + all services), model_custom_endpoint_custom (custom models + custom services).
     * @param string $CreateTime Creation time. Format: YYYY-MM-DD HH:mm:ss.
     * @param string $UpdateTime Update time. Format: YYYY-MM-DD HH:mm:ss.
     * @param string $AppId Application ID.
     * @param boolean $Editable Whether it is editable. true means editable, false means non-editable.
     * @param array $BindingItems List of bound resources. Distinguishes between endpoint and model types.
     * @param array $IpWhitelist IP allowlist. IPv4 and CIDR formats are supported. An empty array indicates no IP restriction.
     * @param string $Creator When Platform is maas, this field is empty.
     * @param array $QuotaSet Token quota information in multiple dimensions. This field is not returned if no quota is configured.
     * @param string $QuotaStatus Token quota status. An empty string means no quota package is configured. `active` means configured and currently available. `inactive` means configured but quota exhausted.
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
        if (array_key_exists("ApiKeyId",$param) and $param["ApiKeyId"] !== null) {
            $this->ApiKeyId = $param["ApiKeyId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("ApiKey",$param) and $param["ApiKey"] !== null) {
            $this->ApiKey = $param["ApiKey"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("Platform",$param) and $param["Platform"] !== null) {
            $this->Platform = $param["Platform"];
        }

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("SubUin",$param) and $param["SubUin"] !== null) {
            $this->SubUin = $param["SubUin"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("BindType",$param) and $param["BindType"] !== null) {
            $this->BindType = $param["BindType"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("Editable",$param) and $param["Editable"] !== null) {
            $this->Editable = $param["Editable"];
        }

        if (array_key_exists("BindingItems",$param) and $param["BindingItems"] !== null) {
            $this->BindingItems = [];
            foreach ($param["BindingItems"] as $key => $value){
                $obj = new BindingItem();
                $obj->deserialize($value);
                array_push($this->BindingItems, $obj);
            }
        }

        if (array_key_exists("IpWhitelist",$param) and $param["IpWhitelist"] !== null) {
            $this->IpWhitelist = $param["IpWhitelist"];
        }

        if (array_key_exists("Creator",$param) and $param["Creator"] !== null) {
            $this->Creator = $param["Creator"];
        }

        if (array_key_exists("QuotaSet",$param) and $param["QuotaSet"] !== null) {
            $this->QuotaSet = [];
            foreach ($param["QuotaSet"] as $key => $value){
                $obj = new QuotaInfo();
                $obj->deserialize($value);
                array_push($this->QuotaSet, $obj);
            }
        }

        if (array_key_exists("QuotaStatus",$param) and $param["QuotaStatus"] !== null) {
            $this->QuotaStatus = $param["QuotaStatus"];
        }
    }
}
