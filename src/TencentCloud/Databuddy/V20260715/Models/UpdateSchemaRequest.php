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
 * UpdateSchema request structure.
 *
 * @method string getCatalogName() Obtain <p>Data catalog name. Required.</p>
 * @method void setCatalogName(string $CatalogName) Set <p>Data catalog name. Required.</p>
 * @method string getSchemaName() Obtain <p>schema name. Required.</p>
 * @method void setSchemaName(string $SchemaName) Set <p>schema name. Required.</p>
 * @method string getWorkspaceId() Obtain <p>Unique id of the workspace where the call is made. Required.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Unique id of the workspace where the call is made. Required.</p>
 * @method string getNewComment() Obtain <p>New description. Optional. If empty, the comment is not modified.</p>
 * @method void setNewComment(string $NewComment) Set <p>New description. Optional. If empty, the comment is not modified.</p>
 * @method string getConnectionId() Obtain <p>Data source connection ID. Optional. The analytics edition catalog does not support write operations. If a non-empty value is passed, an error is returned. You can obtain the ID through ListConnections.</p>
 * @method void setConnectionId(string $ConnectionId) Set <p>Data source connection ID. Optional. The analytics edition catalog does not support write operations. If a non-empty value is passed, an error is returned. You can obtain the ID through ListConnections.</p>
 * @method string getCatalogSource() Obtain <p>Data catalog source. Optional (new field added for Setats fusion). Valid values: METALAKE (pro edition tclake) / CONNECTION (analytics edition Linked Catalog) / SETATS (Setats metadata). Routing priority: Explicit non-empty CatalogSource &gt; Non-empty ConnectionId (treated as CONNECTION) &gt; Default METALAKE. If CatalogSource is not empty, ConnectionId is ignored.</p>
 * @method void setCatalogSource(string $CatalogSource) Set <p>Data catalog source. Optional (new field added for Setats fusion). Valid values: METALAKE (pro edition tclake) / CONNECTION (analytics edition Linked Catalog) / SETATS (Setats metadata). Routing priority: Explicit non-empty CatalogSource &gt; Non-empty ConnectionId (treated as CONNECTION) &gt; Default METALAKE. If CatalogSource is not empty, ConnectionId is ignored.</p>
 */
class UpdateSchemaRequest extends AbstractModel
{
    /**
     * @var string <p>Data catalog name. Required.</p>
     */
    public $CatalogName;

    /**
     * @var string <p>schema name. Required.</p>
     */
    public $SchemaName;

    /**
     * @var string <p>Unique id of the workspace where the call is made. Required.</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>New description. Optional. If empty, the comment is not modified.</p>
     */
    public $NewComment;

    /**
     * @var string <p>Data source connection ID. Optional. The analytics edition catalog does not support write operations. If a non-empty value is passed, an error is returned. You can obtain the ID through ListConnections.</p>
     */
    public $ConnectionId;

    /**
     * @var string <p>Data catalog source. Optional (new field added for Setats fusion). Valid values: METALAKE (pro edition tclake) / CONNECTION (analytics edition Linked Catalog) / SETATS (Setats metadata). Routing priority: Explicit non-empty CatalogSource &gt; Non-empty ConnectionId (treated as CONNECTION) &gt; Default METALAKE. If CatalogSource is not empty, ConnectionId is ignored.</p>
     */
    public $CatalogSource;

    /**
     * @param string $CatalogName <p>Data catalog name. Required.</p>
     * @param string $SchemaName <p>schema name. Required.</p>
     * @param string $WorkspaceId <p>Unique id of the workspace where the call is made. Required.</p>
     * @param string $NewComment <p>New description. Optional. If empty, the comment is not modified.</p>
     * @param string $ConnectionId <p>Data source connection ID. Optional. The analytics edition catalog does not support write operations. If a non-empty value is passed, an error is returned. You can obtain the ID through ListConnections.</p>
     * @param string $CatalogSource <p>Data catalog source. Optional (new field added for Setats fusion). Valid values: METALAKE (pro edition tclake) / CONNECTION (analytics edition Linked Catalog) / SETATS (Setats metadata). Routing priority: Explicit non-empty CatalogSource &gt; Non-empty ConnectionId (treated as CONNECTION) &gt; Default METALAKE. If CatalogSource is not empty, ConnectionId is ignored.</p>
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

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("NewComment",$param) and $param["NewComment"] !== null) {
            $this->NewComment = $param["NewComment"];
        }

        if (array_key_exists("ConnectionId",$param) and $param["ConnectionId"] !== null) {
            $this->ConnectionId = $param["ConnectionId"];
        }

        if (array_key_exists("CatalogSource",$param) and $param["CatalogSource"] !== null) {
            $this->CatalogSource = $param["CatalogSource"];
        }
    }
}
