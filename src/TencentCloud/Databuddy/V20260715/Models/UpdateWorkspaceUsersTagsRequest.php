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
 * UpdateWorkspaceUsersTags request structure.
 *
 * @method array getUserUins() Obtain <p>Required. List of user UINs. A maximum of 100 UINs can be specified at a time.</p>
 * @method void setUserUins(array $UserUins) Set <p>Required. List of user UINs. A maximum of 100 UINs can be specified at a time.</p>
 * @method string getWorkspaceId() Obtain <p>Required. Workspace ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Required. Workspace ID</p>
 * @method array getTags() Obtain <p>Set of tags to update (tag dimensions and tag values are specified by ID). Overwrite semantics: After being passed in, it overwrites all directly bound tags of the target user. If not passed in or an empty array is passed in, all directly bound tags of the target user are cleared. In each element, TagId is required, and Values[].TagValueId is required. The passed-in TagValue, Source, and GroupNames are not read by the server and do not need to be passed in. Tag dimensions and tag values can be created through CreateTags / CreateTagValues first, and then their IDs can be obtained through ListTags (TagId is from Items[].TagId, and TagValueId is from Items[].TagValues[].TagValueId).</p>
 * @method void setTags(array $Tags) Set <p>Set of tags to update (tag dimensions and tag values are specified by ID). Overwrite semantics: After being passed in, it overwrites all directly bound tags of the target user. If not passed in or an empty array is passed in, all directly bound tags of the target user are cleared. In each element, TagId is required, and Values[].TagValueId is required. The passed-in TagValue, Source, and GroupNames are not read by the server and do not need to be passed in. Tag dimensions and tag values can be created through CreateTags / CreateTagValues first, and then their IDs can be obtained through ListTags (TagId is from Items[].TagId, and TagValueId is from Items[].TagValues[].TagValueId).</p>
 */
class UpdateWorkspaceUsersTagsRequest extends AbstractModel
{
    /**
     * @var array <p>Required. List of user UINs. A maximum of 100 UINs can be specified at a time.</p>
     */
    public $UserUins;

    /**
     * @var string <p>Required. Workspace ID</p>
     */
    public $WorkspaceId;

    /**
     * @var array <p>Set of tags to update (tag dimensions and tag values are specified by ID). Overwrite semantics: After being passed in, it overwrites all directly bound tags of the target user. If not passed in or an empty array is passed in, all directly bound tags of the target user are cleared. In each element, TagId is required, and Values[].TagValueId is required. The passed-in TagValue, Source, and GroupNames are not read by the server and do not need to be passed in. Tag dimensions and tag values can be created through CreateTags / CreateTagValues first, and then their IDs can be obtained through ListTags (TagId is from Items[].TagId, and TagValueId is from Items[].TagValues[].TagValueId).</p>
     */
    public $Tags;

    /**
     * @param array $UserUins <p>Required. List of user UINs. A maximum of 100 UINs can be specified at a time.</p>
     * @param string $WorkspaceId <p>Required. Workspace ID</p>
     * @param array $Tags <p>Set of tags to update (tag dimensions and tag values are specified by ID). Overwrite semantics: After being passed in, it overwrites all directly bound tags of the target user. If not passed in or an empty array is passed in, all directly bound tags of the target user are cleared. In each element, TagId is required, and Values[].TagValueId is required. The passed-in TagValue, Source, and GroupNames are not read by the server and do not need to be passed in. Tag dimensions and tag values can be created through CreateTags / CreateTagValues first, and then their IDs can be obtained through ListTags (TagId is from Items[].TagId, and TagValueId is from Items[].TagValues[].TagValueId).</p>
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
        if (array_key_exists("UserUins",$param) and $param["UserUins"] !== null) {
            $this->UserUins = $param["UserUins"];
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
