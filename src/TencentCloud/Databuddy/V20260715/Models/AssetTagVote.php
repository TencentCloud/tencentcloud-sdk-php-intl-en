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
 * Asset tag voting records.
 *
 * @method string getId() Obtain Primary key ID
 * @method void setId(string $Id) Set Primary key ID
 * @method string getPropertyType() Obtain Asset type. For valid values, see the AssetType definition, such as CATALOG, SCHEMA, TABLE, VIEW, MODEL, VOLUME, and FUNCTION.
 * @method void setPropertyType(string $PropertyType) Set Asset type. For valid values, see the AssetType definition, such as CATALOG, SCHEMA, TABLE, VIEW, MODEL, VOLUME, and FUNCTION.
 * @method string getPropertyId() Obtain Asset ID.
 * @method void setPropertyId(string $PropertyId) Set Asset ID.
 * @method string getLabelId() Obtain Tag ID.
 * @method void setLabelId(string $LabelId) Set Tag ID.
 * @method string getLabelName() Obtain Tag name.
 * @method void setLabelName(string $LabelName) Set Tag name.
 * @method string getLabelValueId() Obtain Tag value ID.
 * @method void setLabelValueId(string $LabelValueId) Set Tag value ID.
 * @method string getLabelValue() Obtain Tag value.
 * @method void setLabelValue(string $LabelValue) Set Tag value.
 * @method string getCreator() Obtain Creator.
 * @method void setCreator(string $Creator) Set Creator.
 * @method string getModifier() Obtain Modifier
 * @method void setModifier(string $Modifier) Set Modifier
 * @method string getCreateTime() Obtain Creation time.
 * @method void setCreateTime(string $CreateTime) Set Creation time.
 * @method string getModifiedTime() Obtain Modification time.
 * @method void setModifiedTime(string $ModifiedTime) Set Modification time.
 * @method string getOwnerAccount() Obtain Owner account.
 * @method void setOwnerAccount(string $OwnerAccount) Set Owner account.
 * @method integer getType() Obtain Tag type. Valid values: 0=unknown, 1=governance tag, 2=custom tag, 3=attribute tag, 4=desensitization tag.
 * @method void setType(integer $Type) Set Tag type. Valid values: 0=unknown, 1=governance tag, 2=custom tag, 3=attribute tag, 4=desensitization tag.
 * @method boolean getDeleted() Obtain Delete or not
 * @method void setDeleted(boolean $Deleted) Set Delete or not
 */
class AssetTagVote extends AbstractModel
{
    /**
     * @var string Primary key ID
     */
    public $Id;

    /**
     * @var string Asset type. For valid values, see the AssetType definition, such as CATALOG, SCHEMA, TABLE, VIEW, MODEL, VOLUME, and FUNCTION.
     */
    public $PropertyType;

    /**
     * @var string Asset ID.
     */
    public $PropertyId;

    /**
     * @var string Tag ID.
     */
    public $LabelId;

    /**
     * @var string Tag name.
     */
    public $LabelName;

    /**
     * @var string Tag value ID.
     */
    public $LabelValueId;

    /**
     * @var string Tag value.
     */
    public $LabelValue;

    /**
     * @var string Creator.
     */
    public $Creator;

    /**
     * @var string Modifier
     */
    public $Modifier;

    /**
     * @var string Creation time.
     */
    public $CreateTime;

    /**
     * @var string Modification time.
     */
    public $ModifiedTime;

    /**
     * @var string Owner account.
     */
    public $OwnerAccount;

    /**
     * @var integer Tag type. Valid values: 0=unknown, 1=governance tag, 2=custom tag, 3=attribute tag, 4=desensitization tag.
     */
    public $Type;

    /**
     * @var boolean Delete or not
     */
    public $Deleted;

    /**
     * @param string $Id Primary key ID
     * @param string $PropertyType Asset type. For valid values, see the AssetType definition, such as CATALOG, SCHEMA, TABLE, VIEW, MODEL, VOLUME, and FUNCTION.
     * @param string $PropertyId Asset ID.
     * @param string $LabelId Tag ID.
     * @param string $LabelName Tag name.
     * @param string $LabelValueId Tag value ID.
     * @param string $LabelValue Tag value.
     * @param string $Creator Creator.
     * @param string $Modifier Modifier
     * @param string $CreateTime Creation time.
     * @param string $ModifiedTime Modification time.
     * @param string $OwnerAccount Owner account.
     * @param integer $Type Tag type. Valid values: 0=unknown, 1=governance tag, 2=custom tag, 3=attribute tag, 4=desensitization tag.
     * @param boolean $Deleted Delete or not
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("PropertyType",$param) and $param["PropertyType"] !== null) {
            $this->PropertyType = $param["PropertyType"];
        }

        if (array_key_exists("PropertyId",$param) and $param["PropertyId"] !== null) {
            $this->PropertyId = $param["PropertyId"];
        }

        if (array_key_exists("LabelId",$param) and $param["LabelId"] !== null) {
            $this->LabelId = $param["LabelId"];
        }

        if (array_key_exists("LabelName",$param) and $param["LabelName"] !== null) {
            $this->LabelName = $param["LabelName"];
        }

        if (array_key_exists("LabelValueId",$param) and $param["LabelValueId"] !== null) {
            $this->LabelValueId = $param["LabelValueId"];
        }

        if (array_key_exists("LabelValue",$param) and $param["LabelValue"] !== null) {
            $this->LabelValue = $param["LabelValue"];
        }

        if (array_key_exists("Creator",$param) and $param["Creator"] !== null) {
            $this->Creator = $param["Creator"];
        }

        if (array_key_exists("Modifier",$param) and $param["Modifier"] !== null) {
            $this->Modifier = $param["Modifier"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("ModifiedTime",$param) and $param["ModifiedTime"] !== null) {
            $this->ModifiedTime = $param["ModifiedTime"];
        }

        if (array_key_exists("OwnerAccount",$param) and $param["OwnerAccount"] !== null) {
            $this->OwnerAccount = $param["OwnerAccount"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Deleted",$param) and $param["Deleted"] !== null) {
            $this->Deleted = $param["Deleted"];
        }
    }
}
