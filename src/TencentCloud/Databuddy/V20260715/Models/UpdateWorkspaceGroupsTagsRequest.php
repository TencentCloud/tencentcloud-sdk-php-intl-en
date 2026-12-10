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
 * UpdateWorkspaceGroupsTags request structure.
 *
 * @method array getGroupIds() Obtain <p>Required. List of user group IDs, with a maximum of 100 per request. You can obtain the IDs through the ListWorkspaceGroups API.</p>
 * @method void setGroupIds(array $GroupIds) Set <p>Required. List of user group IDs, with a maximum of 100 per request. You can obtain the IDs through the ListWorkspaceGroups API.</p>
 * @method string getWorkspaceId() Obtain <p>Required. Workspace ID.</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Required. Workspace ID.</p>
 * @method array getTags() Obtain <p>Tag list. Overwrites the tags of the user group. If this parameter is specified, tags are overwritten. If it is not specified or is empty, all tags are cleared.</p>
 * @method void setTags(array $Tags) Set <p>Tag list. Overwrites the tags of the user group. If this parameter is specified, tags are overwritten. If it is not specified or is empty, all tags are cleared.</p>
 */
class UpdateWorkspaceGroupsTagsRequest extends AbstractModel
{
    /**
     * @var array <p>Required. List of user group IDs, with a maximum of 100 per request. You can obtain the IDs through the ListWorkspaceGroups API.</p>
     */
    public $GroupIds;

    /**
     * @var string <p>Required. Workspace ID.</p>
     */
    public $WorkspaceId;

    /**
     * @var array <p>Tag list. Overwrites the tags of the user group. If this parameter is specified, tags are overwritten. If it is not specified or is empty, all tags are cleared.</p>
     */
    public $Tags;

    /**
     * @param array $GroupIds <p>Required. List of user group IDs, with a maximum of 100 per request. You can obtain the IDs through the ListWorkspaceGroups API.</p>
     * @param string $WorkspaceId <p>Required. Workspace ID.</p>
     * @param array $Tags <p>Tag list. Overwrites the tags of the user group. If this parameter is specified, tags are overwritten. If it is not specified or is empty, all tags are cleared.</p>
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
        if (array_key_exists("GroupIds",$param) and $param["GroupIds"] !== null) {
            $this->GroupIds = $param["GroupIds"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new UserTagInfo();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }
    }
}
