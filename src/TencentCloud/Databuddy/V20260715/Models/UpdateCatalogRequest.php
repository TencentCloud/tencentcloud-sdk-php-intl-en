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
 * UpdateCatalog request structure.
 *
 * @method string getCatalogName() Obtain Data catalog name. Required.
 * @method void setCatalogName(string $CatalogName) Set Data catalog name. Required.
 * @method string getWorkspaceId() Obtain Unique id of the workspace where the call is made. Required.
 * @method void setWorkspaceId(string $WorkspaceId) Set Unique id of the workspace where the call is made. Required.
 * @method string getNewComment() Obtain New description. Optional. If it is empty, the comment will not be modified.
 * @method void setNewComment(string $NewComment) Set New description. Optional. If it is empty, the comment will not be modified.
 * @method string getConnectionId() Obtain Data source connection ID. Optional. The analysis edition catalog does not support write operations. If a non-empty value is passed in, an error will be returned.
 * @method void setConnectionId(string $ConnectionId) Set Data source connection ID. Optional. The analysis edition catalog does not support write operations. If a non-empty value is passed in, an error will be returned.
 * @method string getCatalogSource() Obtain Data catalog source. Optional (new field added for Setats fusion). Valid values: METALAKE (pro edition tclake) / CONNECTION (analysis edition Linked Catalog) / SETATS (Setats metadata). Routing priority: Explicit non-empty CatalogSource > non-empty ConnectionId (treated as CONNECTION) > default METALAKE. If CatalogSource is not empty, ConnectionId will be ignored.
 * @method void setCatalogSource(string $CatalogSource) Set Data catalog source. Optional (new field added for Setats fusion). Valid values: METALAKE (pro edition tclake) / CONNECTION (analysis edition Linked Catalog) / SETATS (Setats metadata). Routing priority: Explicit non-empty CatalogSource > non-empty ConnectionId (treated as CONNECTION) > default METALAKE. If CatalogSource is not empty, ConnectionId will be ignored.
 */
class UpdateCatalogRequest extends AbstractModel
{
    /**
     * @var string Data catalog name. Required.
     */
    public $CatalogName;

    /**
     * @var string Unique id of the workspace where the call is made. Required.
     */
    public $WorkspaceId;

    /**
     * @var string New description. Optional. If it is empty, the comment will not be modified.
     */
    public $NewComment;

    /**
     * @var string Data source connection ID. Optional. The analysis edition catalog does not support write operations. If a non-empty value is passed in, an error will be returned.
     */
    public $ConnectionId;

    /**
     * @var string Data catalog source. Optional (new field added for Setats fusion). Valid values: METALAKE (pro edition tclake) / CONNECTION (analysis edition Linked Catalog) / SETATS (Setats metadata). Routing priority: Explicit non-empty CatalogSource > non-empty ConnectionId (treated as CONNECTION) > default METALAKE. If CatalogSource is not empty, ConnectionId will be ignored.
     */
    public $CatalogSource;

    /**
     * @param string $CatalogName Data catalog name. Required.
     * @param string $WorkspaceId Unique id of the workspace where the call is made. Required.
     * @param string $NewComment New description. Optional. If it is empty, the comment will not be modified.
     * @param string $ConnectionId Data source connection ID. Optional. The analysis edition catalog does not support write operations. If a non-empty value is passed in, an error will be returned.
     * @param string $CatalogSource Data catalog source. Optional (new field added for Setats fusion). Valid values: METALAKE (pro edition tclake) / CONNECTION (analysis edition Linked Catalog) / SETATS (Setats metadata). Routing priority: Explicit non-empty CatalogSource > non-empty ConnectionId (treated as CONNECTION) > default METALAKE. If CatalogSource is not empty, ConnectionId will be ignored.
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
