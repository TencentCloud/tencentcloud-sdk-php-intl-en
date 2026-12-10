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
 * CreateCatalog request structure.
 *
 * @method string getName() Obtain catalog name
 * @method void setName(string $Name) Set catalog name
 * @method string getType() Obtain catalog type. Valid values: TABLE, MODEL, and VOLUME.
 * @method void setType(string $Type) Set catalog type. Valid values: TABLE, MODEL, and VOLUME.
 * @method string getWorkspaceId() Obtain Unique workspace id.
 * @method void setWorkspaceId(string $WorkspaceId) Set Unique workspace id.
 * @method string getComment() Obtain Description.
 * @method void setComment(string $Comment) Set Description.
 * @method string getConnectionId() Obtain connection ID.
 * @method void setConnectionId(string $ConnectionId) Set connection ID.
 * @method string getCatalogSource() Obtain Data catalog source. This parameter is optional (a new field in the integrated version). Valid values refer to CatalogSourceEnum: METALAKE (professional edition)/CONNECTION (analysis edition). If this parameter is not specified, METALAKE is used by default.
 * @method void setCatalogSource(string $CatalogSource) Set Data catalog source. This parameter is optional (a new field in the integrated version). Valid values refer to CatalogSourceEnum: METALAKE (professional edition)/CONNECTION (analysis edition). If this parameter is not specified, METALAKE is used by default.
 * @method string getConnectionCatalogName() Obtain Name of the data catalog or database on the connection side. This parameter is required for three-part data sources and optional for two-part data sources (such as MySQL). For three-part data sources with MySQL kernel (such as Doris/StarRocks/TChouse-D), enter the external catalog name. For three-part data sources with PG kernel (such as PostgreSQL/Tencent PG/GaussDB/Hologres), enter the databaseName. For two-part data sources such as MySQL, leave this parameter empty.
 * @method void setConnectionCatalogName(string $ConnectionCatalogName) Set Name of the data catalog or database on the connection side. This parameter is required for three-part data sources and optional for two-part data sources (such as MySQL). For three-part data sources with MySQL kernel (such as Doris/StarRocks/TChouse-D), enter the external catalog name. For three-part data sources with PG kernel (such as PostgreSQL/Tencent PG/GaussDB/Hologres), enter the databaseName. For two-part data sources such as MySQL, leave this parameter empty.
 * @method CatalogAutoCollectConfig getAutoCollectConfig() Obtain Automatic metadata collection configuration. This parameter is optional. It applies only to the original API for creating a CONNECTION direct-connect catalog and does not participate in the catalog creation logic. The behavior is determined by the presence of the outer message: If not specified, the previous behavior is retained, and only the catalog is created without creating a collection task. If specified and the configuration is valid, a collection task is created after the catalog is created successfully, and the task runs once immediately. Explicitly passing {} is an invalid configuration, but it does not block catalog creation or roll back the catalog. The catalog is retained and no collection task is created. Automatic collection results do not extend CreateCatalogRsp; the response still returns only CatalogId.
 * @method void setAutoCollectConfig(CatalogAutoCollectConfig $AutoCollectConfig) Set Automatic metadata collection configuration. This parameter is optional. It applies only to the original API for creating a CONNECTION direct-connect catalog and does not participate in the catalog creation logic. The behavior is determined by the presence of the outer message: If not specified, the previous behavior is retained, and only the catalog is created without creating a collection task. If specified and the configuration is valid, a collection task is created after the catalog is created successfully, and the task runs once immediately. Explicitly passing {} is an invalid configuration, but it does not block catalog creation or roll back the catalog. The catalog is retained and no collection task is created. Automatic collection results do not extend CreateCatalogRsp; the response still returns only CatalogId.
 */
class CreateCatalogRequest extends AbstractModel
{
    /**
     * @var string catalog name
     */
    public $Name;

    /**
     * @var string catalog type. Valid values: TABLE, MODEL, and VOLUME.
     */
    public $Type;

    /**
     * @var string Unique workspace id.
     */
    public $WorkspaceId;

    /**
     * @var string Description.
     */
    public $Comment;

    /**
     * @var string connection ID.
     */
    public $ConnectionId;

    /**
     * @var string Data catalog source. This parameter is optional (a new field in the integrated version). Valid values refer to CatalogSourceEnum: METALAKE (professional edition)/CONNECTION (analysis edition). If this parameter is not specified, METALAKE is used by default.
     */
    public $CatalogSource;

    /**
     * @var string Name of the data catalog or database on the connection side. This parameter is required for three-part data sources and optional for two-part data sources (such as MySQL). For three-part data sources with MySQL kernel (such as Doris/StarRocks/TChouse-D), enter the external catalog name. For three-part data sources with PG kernel (such as PostgreSQL/Tencent PG/GaussDB/Hologres), enter the databaseName. For two-part data sources such as MySQL, leave this parameter empty.
     */
    public $ConnectionCatalogName;

    /**
     * @var CatalogAutoCollectConfig Automatic metadata collection configuration. This parameter is optional. It applies only to the original API for creating a CONNECTION direct-connect catalog and does not participate in the catalog creation logic. The behavior is determined by the presence of the outer message: If not specified, the previous behavior is retained, and only the catalog is created without creating a collection task. If specified and the configuration is valid, a collection task is created after the catalog is created successfully, and the task runs once immediately. Explicitly passing {} is an invalid configuration, but it does not block catalog creation or roll back the catalog. The catalog is retained and no collection task is created. Automatic collection results do not extend CreateCatalogRsp; the response still returns only CatalogId.
     */
    public $AutoCollectConfig;

    /**
     * @param string $Name catalog name
     * @param string $Type catalog type. Valid values: TABLE, MODEL, and VOLUME.
     * @param string $WorkspaceId Unique workspace id.
     * @param string $Comment Description.
     * @param string $ConnectionId connection ID.
     * @param string $CatalogSource Data catalog source. This parameter is optional (a new field in the integrated version). Valid values refer to CatalogSourceEnum: METALAKE (professional edition)/CONNECTION (analysis edition). If this parameter is not specified, METALAKE is used by default.
     * @param string $ConnectionCatalogName Name of the data catalog or database on the connection side. This parameter is required for three-part data sources and optional for two-part data sources (such as MySQL). For three-part data sources with MySQL kernel (such as Doris/StarRocks/TChouse-D), enter the external catalog name. For three-part data sources with PG kernel (such as PostgreSQL/Tencent PG/GaussDB/Hologres), enter the databaseName. For two-part data sources such as MySQL, leave this parameter empty.
     * @param CatalogAutoCollectConfig $AutoCollectConfig Automatic metadata collection configuration. This parameter is optional. It applies only to the original API for creating a CONNECTION direct-connect catalog and does not participate in the catalog creation logic. The behavior is determined by the presence of the outer message: If not specified, the previous behavior is retained, and only the catalog is created without creating a collection task. If specified and the configuration is valid, a collection task is created after the catalog is created successfully, and the task runs once immediately. Explicitly passing {} is an invalid configuration, but it does not block catalog creation or roll back the catalog. The catalog is retained and no collection task is created. Automatic collection results do not extend CreateCatalogRsp; the response still returns only CatalogId.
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }

        if (array_key_exists("ConnectionId",$param) and $param["ConnectionId"] !== null) {
            $this->ConnectionId = $param["ConnectionId"];
        }

        if (array_key_exists("CatalogSource",$param) and $param["CatalogSource"] !== null) {
            $this->CatalogSource = $param["CatalogSource"];
        }

        if (array_key_exists("ConnectionCatalogName",$param) and $param["ConnectionCatalogName"] !== null) {
            $this->ConnectionCatalogName = $param["ConnectionCatalogName"];
        }

        if (array_key_exists("AutoCollectConfig",$param) and $param["AutoCollectConfig"] !== null) {
            $this->AutoCollectConfig = new CatalogAutoCollectConfig();
            $this->AutoCollectConfig->deserialize($param["AutoCollectConfig"]);
        }
    }
}
