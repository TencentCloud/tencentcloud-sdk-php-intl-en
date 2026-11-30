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
 * ListSecrets request structure.
 *
 * @method integer getOffset() Obtain <p>Start position of the query list, starting from 0. The default value is 0 if not set.</p>
 * @method void setOffset(integer $Offset) Set <p>Start position of the query list, starting from 0. The default value is 0 if not set.</p>
 * @method integer getLimit() Obtain <p>Maximum number of results returned for a single query. The default value is 20 if it is set to 0 or not set.</p>
 * @method void setLimit(integer $Limit) Set <p>Maximum number of results returned for a single query. The default value is 20 if it is set to 0 or not set.</p>
 * @method integer getOrderType() Obtain <p>Sorting method by creation time. The default value is 0, which indicates descending order. 1 indicates ascending order.</p>
 * @method void setOrderType(integer $OrderType) Set <p>Sorting method by creation time. The default value is 0, which indicates descending order. 1 indicates ascending order.</p>
 * @method integer getState() Obtain <p>Filters by credential status.<br>The default value is 0, which indicates querying all.<br>1 -- Indicates querying the list of Enabled credentials.<br>2 -- Indicates querying the list of Disabled credentials.<br>3 -- Indicates querying the list of PendingDelete credentials.<br>4 -- Indicates PendingCreate.<br>5 -- Indicates CreateFailed.<br>The PendingCreate and CreateFailed statuses only take effect when SecretType is a cloud product credential.</p>
 * @method void setState(integer $State) Set <p>Filters by credential status.<br>The default value is 0, which indicates querying all.<br>1 -- Indicates querying the list of Enabled credentials.<br>2 -- Indicates querying the list of Disabled credentials.<br>3 -- Indicates querying the list of PendingDelete credentials.<br>4 -- Indicates PendingCreate.<br>5 -- Indicates CreateFailed.<br>The PendingCreate and CreateFailed statuses only take effect when SecretType is a cloud product credential.</p>
 * @method string getSearchSecretName() Obtain <p>Filters by credential name. An empty value indicates no filtering.</p>
 * @method void setSearchSecretName(string $SearchSecretName) Set <p>Filters by credential name. An empty value indicates no filtering.</p>
 * @method array getTagFilters() Obtain <p>Tag filter condition.</p>
 * @method void setTagFilters(array $TagFilters) Set <p>Tag filter condition.</p>
 * @method integer getSecretType() Obtain <p>0 -- Indicates a user-defined credential. The default value is 0.<br>1 -- Indicates a user cloud product credential.<br>2 -- Indicates an SSH key pair credential.<br>3 -- Indicates a cloud API key pair credential.</p>
 * @method void setSecretType(integer $SecretType) Set <p>0 -- Indicates a user-defined credential. The default value is 0.<br>1 -- Indicates a user cloud product credential.<br>2 -- Indicates an SSH key pair credential.<br>3 -- Indicates a cloud API key pair credential.</p>
 * @method string getProductName() Obtain <p>This parameter only takes effect when the SecretType parameter value is 1.<br>When the SecretType value is 1:<br>If the ProductName value is empty, it indicates querying all types of cloud product credentials.<br>If the ProductName value is a specified cloud product value such as Mysql, it indicates querying Mysql database credentials.<br>If the ProductName value contains multiple cloud product values, such as Mysql,Tdsql-mysql,Tdsql_C_Mysql (multiple values separated by commas), it indicates querying credentials of three cloud product types.<br>For the supported cloud product list, call the DescribeSupportedProducts API.</p>
 * @method void setProductName(string $ProductName) Set <p>This parameter only takes effect when the SecretType parameter value is 1.<br>When the SecretType value is 1:<br>If the ProductName value is empty, it indicates querying all types of cloud product credentials.<br>If the ProductName value is a specified cloud product value such as Mysql, it indicates querying Mysql database credentials.<br>If the ProductName value contains multiple cloud product values, such as Mysql,Tdsql-mysql,Tdsql_C_Mysql (multiple values separated by commas), it indicates querying credentials of three cloud product types.<br>For the supported cloud product list, call the DescribeSupportedProducts API.</p>
 * @method integer getEncryptType() Obtain <p>Credential encryption type</p><p>Valid values:</p><ul><li>0: KMS key encryption</li><li>1: Soft key encryption</li></ul><p>Default value: 0</p>
 * @method void setEncryptType(integer $EncryptType) Set <p>Credential encryption type</p><p>Valid values:</p><ul><li>0: KMS key encryption</li><li>1: Soft key encryption</li></ul><p>Default value: 0</p>
 * @method string getInstanceID() Obtain <p>Cloud product instance ID</p>
 * @method void setInstanceID(string $InstanceID) Set <p>Cloud product instance ID</p>
 */
class ListSecretsRequest extends AbstractModel
{
    /**
     * @var integer <p>Start position of the query list, starting from 0. The default value is 0 if not set.</p>
     */
    public $Offset;

    /**
     * @var integer <p>Maximum number of results returned for a single query. The default value is 20 if it is set to 0 or not set.</p>
     */
    public $Limit;

    /**
     * @var integer <p>Sorting method by creation time. The default value is 0, which indicates descending order. 1 indicates ascending order.</p>
     */
    public $OrderType;

    /**
     * @var integer <p>Filters by credential status.<br>The default value is 0, which indicates querying all.<br>1 -- Indicates querying the list of Enabled credentials.<br>2 -- Indicates querying the list of Disabled credentials.<br>3 -- Indicates querying the list of PendingDelete credentials.<br>4 -- Indicates PendingCreate.<br>5 -- Indicates CreateFailed.<br>The PendingCreate and CreateFailed statuses only take effect when SecretType is a cloud product credential.</p>
     */
    public $State;

    /**
     * @var string <p>Filters by credential name. An empty value indicates no filtering.</p>
     */
    public $SearchSecretName;

    /**
     * @var array <p>Tag filter condition.</p>
     */
    public $TagFilters;

    /**
     * @var integer <p>0 -- Indicates a user-defined credential. The default value is 0.<br>1 -- Indicates a user cloud product credential.<br>2 -- Indicates an SSH key pair credential.<br>3 -- Indicates a cloud API key pair credential.</p>
     */
    public $SecretType;

    /**
     * @var string <p>This parameter only takes effect when the SecretType parameter value is 1.<br>When the SecretType value is 1:<br>If the ProductName value is empty, it indicates querying all types of cloud product credentials.<br>If the ProductName value is a specified cloud product value such as Mysql, it indicates querying Mysql database credentials.<br>If the ProductName value contains multiple cloud product values, such as Mysql,Tdsql-mysql,Tdsql_C_Mysql (multiple values separated by commas), it indicates querying credentials of three cloud product types.<br>For the supported cloud product list, call the DescribeSupportedProducts API.</p>
     */
    public $ProductName;

    /**
     * @var integer <p>Credential encryption type</p><p>Valid values:</p><ul><li>0: KMS key encryption</li><li>1: Soft key encryption</li></ul><p>Default value: 0</p>
     */
    public $EncryptType;

    /**
     * @var string <p>Cloud product instance ID</p>
     */
    public $InstanceID;

    /**
     * @param integer $Offset <p>Start position of the query list, starting from 0. The default value is 0 if not set.</p>
     * @param integer $Limit <p>Maximum number of results returned for a single query. The default value is 20 if it is set to 0 or not set.</p>
     * @param integer $OrderType <p>Sorting method by creation time. The default value is 0, which indicates descending order. 1 indicates ascending order.</p>
     * @param integer $State <p>Filters by credential status.<br>The default value is 0, which indicates querying all.<br>1 -- Indicates querying the list of Enabled credentials.<br>2 -- Indicates querying the list of Disabled credentials.<br>3 -- Indicates querying the list of PendingDelete credentials.<br>4 -- Indicates PendingCreate.<br>5 -- Indicates CreateFailed.<br>The PendingCreate and CreateFailed statuses only take effect when SecretType is a cloud product credential.</p>
     * @param string $SearchSecretName <p>Filters by credential name. An empty value indicates no filtering.</p>
     * @param array $TagFilters <p>Tag filter condition.</p>
     * @param integer $SecretType <p>0 -- Indicates a user-defined credential. The default value is 0.<br>1 -- Indicates a user cloud product credential.<br>2 -- Indicates an SSH key pair credential.<br>3 -- Indicates a cloud API key pair credential.</p>
     * @param string $ProductName <p>This parameter only takes effect when the SecretType parameter value is 1.<br>When the SecretType value is 1:<br>If the ProductName value is empty, it indicates querying all types of cloud product credentials.<br>If the ProductName value is a specified cloud product value such as Mysql, it indicates querying Mysql database credentials.<br>If the ProductName value contains multiple cloud product values, such as Mysql,Tdsql-mysql,Tdsql_C_Mysql (multiple values separated by commas), it indicates querying credentials of three cloud product types.<br>For the supported cloud product list, call the DescribeSupportedProducts API.</p>
     * @param integer $EncryptType <p>Credential encryption type</p><p>Valid values:</p><ul><li>0: KMS key encryption</li><li>1: Soft key encryption</li></ul><p>Default value: 0</p>
     * @param string $InstanceID <p>Cloud product instance ID</p>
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
        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("OrderType",$param) and $param["OrderType"] !== null) {
            $this->OrderType = $param["OrderType"];
        }

        if (array_key_exists("State",$param) and $param["State"] !== null) {
            $this->State = $param["State"];
        }

        if (array_key_exists("SearchSecretName",$param) and $param["SearchSecretName"] !== null) {
            $this->SearchSecretName = $param["SearchSecretName"];
        }

        if (array_key_exists("TagFilters",$param) and $param["TagFilters"] !== null) {
            $this->TagFilters = [];
            foreach ($param["TagFilters"] as $key => $value){
                $obj = new TagFilter();
                $obj->deserialize($value);
                array_push($this->TagFilters, $obj);
            }
        }

        if (array_key_exists("SecretType",$param) and $param["SecretType"] !== null) {
            $this->SecretType = $param["SecretType"];
        }

        if (array_key_exists("ProductName",$param) and $param["ProductName"] !== null) {
            $this->ProductName = $param["ProductName"];
        }

        if (array_key_exists("EncryptType",$param) and $param["EncryptType"] !== null) {
            $this->EncryptType = $param["EncryptType"];
        }

        if (array_key_exists("InstanceID",$param) and $param["InstanceID"] !== null) {
            $this->InstanceID = $param["InstanceID"];
        }
    }
}
