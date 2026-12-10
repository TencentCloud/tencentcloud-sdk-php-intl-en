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
 * Model version information
 *
 * @method string getVersion() Obtain Version
 * @method void setVersion(string $Version) Set Version
 * @method string getUri() Obtain Model version uri
 * @method void setUri(string $Uri) Set Model version uri
 * @method string getComment() Obtain Description information
 * @method void setComment(string $Comment) Set Description information
 * @method array getProperties() Obtain Extension parameter.
 * @method void setProperties(array $Properties) Set Extension parameter.
 * @method array getAliases() Obtain Alias
 * @method void setAliases(array $Aliases) Set Alias
 * @method Audit getAudit() Obtain Audit information
 * @method void setAudit(Audit $Audit) Set Audit information
 * @method string getCatalogName() Obtain Catalog Name
 * @method void setCatalogName(string $CatalogName) Set Catalog Name
 * @method string getSchemaName() Obtain Schema Name
 * @method void setSchemaName(string $SchemaName) Set Schema Name
 * @method string getModelName() Obtain Model Name
 * @method void setModelName(string $ModelName) Set Model Name
 * @method array getTags() Obtain Tag list.
 * @method void setTags(array $Tags) Set Tag list.
 * @method string getAssetGuid() Obtain Globally unique asset ID
 * @method void setAssetGuid(string $AssetGuid) Set Globally unique asset ID
 */
class ModelVersionInfo extends AbstractModel
{
    /**
     * @var string Version
     */
    public $Version;

    /**
     * @var string Model version uri
     */
    public $Uri;

    /**
     * @var string Description information
     */
    public $Comment;

    /**
     * @var array Extension parameter.
     */
    public $Properties;

    /**
     * @var array Alias
     */
    public $Aliases;

    /**
     * @var Audit Audit information
     */
    public $Audit;

    /**
     * @var string Catalog Name
     */
    public $CatalogName;

    /**
     * @var string Schema Name
     */
    public $SchemaName;

    /**
     * @var string Model Name
     */
    public $ModelName;

    /**
     * @var array Tag list.
     */
    public $Tags;

    /**
     * @var string Globally unique asset ID
     */
    public $AssetGuid;

    /**
     * @param string $Version Version
     * @param string $Uri Model version uri
     * @param string $Comment Description information
     * @param array $Properties Extension parameter.
     * @param array $Aliases Alias
     * @param Audit $Audit Audit information
     * @param string $CatalogName Catalog Name
     * @param string $SchemaName Schema Name
     * @param string $ModelName Model Name
     * @param array $Tags Tag list.
     * @param string $AssetGuid Globally unique asset ID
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
        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("Uri",$param) and $param["Uri"] !== null) {
            $this->Uri = $param["Uri"];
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

        if (array_key_exists("Aliases",$param) and $param["Aliases"] !== null) {
            $this->Aliases = $param["Aliases"];
        }

        if (array_key_exists("Audit",$param) and $param["Audit"] !== null) {
            $this->Audit = new Audit();
            $this->Audit->deserialize($param["Audit"]);
        }

        if (array_key_exists("CatalogName",$param) and $param["CatalogName"] !== null) {
            $this->CatalogName = $param["CatalogName"];
        }

        if (array_key_exists("SchemaName",$param) and $param["SchemaName"] !== null) {
            $this->SchemaName = $param["SchemaName"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new AssetTagVote();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("AssetGuid",$param) and $param["AssetGuid"] !== null) {
            $this->AssetGuid = $param["AssetGuid"];
        }
    }
}
