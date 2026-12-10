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
 * CreateVolume request structure.
 *
 * @method string getCatalogName() Obtain catalog information
 * @method void setCatalogName(string $CatalogName) Set catalog information
 * @method string getSchemaName() Obtain schema information
 * @method void setSchemaName(string $SchemaName) Set schema information
 * @method string getVolumeName() Obtain Data volume name.
 * @method void setVolumeName(string $VolumeName) Set Data volume name.
 * @method string getWorkspaceId() Obtain Unique id of the workspace where the call is made.
 * @method void setWorkspaceId(string $WorkspaceId) Set Unique id of the workspace where the call is made.
 * @method string getComment() Obtain Description information
 * @method void setComment(string $Comment) Set Description information
 * @method array getProperties() Obtain Extension parameter.
 * @method void setProperties(array $Properties) Set Extension parameter.
 * @method string getStorageLocation() Obtain Storage location.
 * @method void setStorageLocation(string $StorageLocation) Set Storage location.
 * @method string getType() Obtain Data volume type.
 * @method void setType(string $Type) Set Data volume type.
 */
class CreateVolumeRequest extends AbstractModel
{
    /**
     * @var string catalog information
     */
    public $CatalogName;

    /**
     * @var string schema information
     */
    public $SchemaName;

    /**
     * @var string Data volume name.
     */
    public $VolumeName;

    /**
     * @var string Unique id of the workspace where the call is made.
     */
    public $WorkspaceId;

    /**
     * @var string Description information
     */
    public $Comment;

    /**
     * @var array Extension parameter.
     */
    public $Properties;

    /**
     * @var string Storage location.
     */
    public $StorageLocation;

    /**
     * @var string Data volume type.
     */
    public $Type;

    /**
     * @param string $CatalogName catalog information
     * @param string $SchemaName schema information
     * @param string $VolumeName Data volume name.
     * @param string $WorkspaceId Unique id of the workspace where the call is made.
     * @param string $Comment Description information
     * @param array $Properties Extension parameter.
     * @param string $StorageLocation Storage location.
     * @param string $Type Data volume type.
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
        if (array_key_exists("CatalogName",$param) and $param["CatalogName"] !== null) {
            $this->CatalogName = $param["CatalogName"];
        }

        if (array_key_exists("SchemaName",$param) and $param["SchemaName"] !== null) {
            $this->SchemaName = $param["SchemaName"];
        }

        if (array_key_exists("VolumeName",$param) and $param["VolumeName"] !== null) {
            $this->VolumeName = $param["VolumeName"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }

        if (array_key_exists("Properties",$param) and $param["Properties"] !== null) {
            $this->Properties = [];
            foreach ($param["Properties"] as $key => $value){
                $obj = new KVPair();
                $obj->deserialize($value);
                array_push($this->Properties, $obj);
            }
        }

        if (array_key_exists("StorageLocation",$param) and $param["StorageLocation"] !== null) {
            $this->StorageLocation = $param["StorageLocation"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }
    }
}
