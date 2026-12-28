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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateDatabase request structure.
 *
 * @method string getZoneId() Obtain <p>Workspace ID. It must belong to the current account.</p><p>Makers site ID. The site guard is used to confirm that the site belongs to the current account.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Workspace ID. It must belong to the current account.</p><p>Makers site ID. The site guard is used to confirm that the site belongs to the current account.</p>
 * @method string getName() Obtain <p>Database name. It must be 1–31 characters long, start with a lowercase letter, and contain only lowercase letters, digits, or underscores. Reserved words are not allowed.</p><p>Database name. It can contain up to 31 characters and must match ^[a-z][a-z0-9_]{0,30}$. Reserved words are not allowed.</p>
 * @method void setName(string $Name) Set <p>Database name. It must be 1–31 characters long, start with a lowercase letter, and contain only lowercase letters, digits, or underscores. Reserved words are not allowed.</p><p>Database name. It can contain up to 31 characters and must match ^[a-z][a-z0-9_]{0,30}$. Reserved words are not allowed.</p>
 * @method string getDatabaseRegion() Obtain <p>Database region: ap-guangzhou or ap-singapore. It cannot be replaced by the common parameter Region.</p><p>Region where the database resides. Valid values: ap-guangzhou and ap-singapore.</p>
 * @method void setDatabaseRegion(string $DatabaseRegion) Set <p>Database region: ap-guangzhou or ap-singapore. It cannot be replaced by the common parameter Region.</p><p>Region where the database resides. Valid values: ap-guangzhou and ap-singapore.</p>
 * @method string getProjectId() Obtain <p>ID of the project to bind. If omitted, no project is bound.</p><p>Project ID. If not specified, no project is bound. If specified, the project is bound after the database becomes READY, and the alias defaults to Name.</p>
 * @method void setProjectId(string $ProjectId) Set <p>ID of the project to bind. If omitted, no project is bound.</p><p>Project ID. If not specified, no project is bound. If specified, the project is bound after the database becomes READY, and the alias defaults to Name.</p>
 * @method string getAlias() Obtain <p>Binding alias. It takes effect only when ProjectId is specified. Default value: Name. It must be unique within the same project.</p><p>It takes effect only when ProjectId is also specified. Default value: Name. It must match ^[A-Za-z][A-Za-z0-9_]{0,62}$ and be unique within the same project.</p>
 * @method void setAlias(string $Alias) Set <p>Binding alias. It takes effect only when ProjectId is specified. Default value: Name. It must be unique within the same project.</p><p>It takes effect only when ProjectId is also specified. Default value: Name. It must match ^[A-Za-z][A-Za-z0-9_]{0,62}$ and be unique within the same project.</p>
 * @method string getDisplayName() Obtain <p>Display name. It can contain up to 128 characters. Default value: Name.</p><p>Display name. It can contain up to 128 characters. Default value: Name.</p>
 * @method void setDisplayName(string $DisplayName) Set <p>Display name. It can contain up to 128 characters. Default value: Name.</p><p>Display name. It can contain up to 128 characters. Default value: Name.</p>
 */
class CreateDatabaseRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID. It must belong to the current account.</p><p>Makers site ID. The site guard is used to confirm that the site belongs to the current account.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Database name. It must be 1–31 characters long, start with a lowercase letter, and contain only lowercase letters, digits, or underscores. Reserved words are not allowed.</p><p>Database name. It can contain up to 31 characters and must match ^[a-z][a-z0-9_]{0,30}$. Reserved words are not allowed.</p>
     */
    public $Name;

    /**
     * @var string <p>Database region: ap-guangzhou or ap-singapore. It cannot be replaced by the common parameter Region.</p><p>Region where the database resides. Valid values: ap-guangzhou and ap-singapore.</p>
     */
    public $DatabaseRegion;

    /**
     * @var string <p>ID of the project to bind. If omitted, no project is bound.</p><p>Project ID. If not specified, no project is bound. If specified, the project is bound after the database becomes READY, and the alias defaults to Name.</p>
     */
    public $ProjectId;

    /**
     * @var string <p>Binding alias. It takes effect only when ProjectId is specified. Default value: Name. It must be unique within the same project.</p><p>It takes effect only when ProjectId is also specified. Default value: Name. It must match ^[A-Za-z][A-Za-z0-9_]{0,62}$ and be unique within the same project.</p>
     */
    public $Alias;

    /**
     * @var string <p>Display name. It can contain up to 128 characters. Default value: Name.</p><p>Display name. It can contain up to 128 characters. Default value: Name.</p>
     */
    public $DisplayName;

    /**
     * @param string $ZoneId <p>Workspace ID. It must belong to the current account.</p><p>Makers site ID. The site guard is used to confirm that the site belongs to the current account.</p>
     * @param string $Name <p>Database name. It must be 1–31 characters long, start with a lowercase letter, and contain only lowercase letters, digits, or underscores. Reserved words are not allowed.</p><p>Database name. It can contain up to 31 characters and must match ^[a-z][a-z0-9_]{0,30}$. Reserved words are not allowed.</p>
     * @param string $DatabaseRegion <p>Database region: ap-guangzhou or ap-singapore. It cannot be replaced by the common parameter Region.</p><p>Region where the database resides. Valid values: ap-guangzhou and ap-singapore.</p>
     * @param string $ProjectId <p>ID of the project to bind. If omitted, no project is bound.</p><p>Project ID. If not specified, no project is bound. If specified, the project is bound after the database becomes READY, and the alias defaults to Name.</p>
     * @param string $Alias <p>Binding alias. It takes effect only when ProjectId is specified. Default value: Name. It must be unique within the same project.</p><p>It takes effect only when ProjectId is also specified. Default value: Name. It must match ^[A-Za-z][A-Za-z0-9_]{0,62}$ and be unique within the same project.</p>
     * @param string $DisplayName <p>Display name. It can contain up to 128 characters. Default value: Name.</p><p>Display name. It can contain up to 128 characters. Default value: Name.</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("DatabaseRegion",$param) and $param["DatabaseRegion"] !== null) {
            $this->DatabaseRegion = $param["DatabaseRegion"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("Alias",$param) and $param["Alias"] !== null) {
            $this->Alias = $param["Alias"];
        }

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }
    }
}
