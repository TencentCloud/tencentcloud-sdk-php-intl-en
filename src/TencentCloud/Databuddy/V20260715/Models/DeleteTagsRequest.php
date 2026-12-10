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
 * DeleteTags request structure.
 *
 * @method string getWorkspaceId() Obtain Workspace ID (required).
 * @method void setWorkspaceId(string $WorkspaceId) Set Workspace ID (required).
 * @method array getTagIds() Obtain List of tag IDs to delete (required), which is obtained from the Items[].TagId returned by ListTags.
 * @method void setTagIds(array $TagIds) Set List of tag IDs to delete (required), which is obtained from the Items[].TagId returned by ListTags.
 */
class DeleteTagsRequest extends AbstractModel
{
    /**
     * @var string Workspace ID (required).
     */
    public $WorkspaceId;

    /**
     * @var array List of tag IDs to delete (required), which is obtained from the Items[].TagId returned by ListTags.
     */
    public $TagIds;

    /**
     * @param string $WorkspaceId Workspace ID (required).
     * @param array $TagIds List of tag IDs to delete (required), which is obtained from the Items[].TagId returned by ListTags.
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
        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("TagIds",$param) and $param["TagIds"] !== null) {
            $this->TagIds = $param["TagIds"];
        }
    }
}
