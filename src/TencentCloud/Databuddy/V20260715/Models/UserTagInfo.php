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
 * User/user group tag dimensions (independent structure in the user management domain, decoupled from common TagInfo, for use only by user/user group tag APIs)
 *
 * @method string getTagId() Obtain <p>Tag dimension ID. Required in ID-mode write APIs (UpdateWorkspaceUsersTags / UpdateWorkspaceGroupsTags). It can be obtained from the Items[].TagId output parameter of the ListTags API, or obtained after creating a tag through CreateTags. It does not need to be passed in for name-mode APIs (AttachWorkspaceUserTags / DetachWorkspaceUserTags). It is returned in the output parameters of query APIs. If the ID does not exist or has been deleted, the API reports the error TagNotExist.</p>
 * @method void setTagId(string $TagId) Set <p>Tag dimension ID. Required in ID-mode write APIs (UpdateWorkspaceUsersTags / UpdateWorkspaceGroupsTags). It can be obtained from the Items[].TagId output parameter of the ListTags API, or obtained after creating a tag through CreateTags. It does not need to be passed in for name-mode APIs (AttachWorkspaceUserTags / DetachWorkspaceUserTags). It is returned in the output parameters of query APIs. If the ID does not exist or has been deleted, the API reports the error TagNotExist.</p>
 * @method string getTagName() Obtain <p>Tag name. Required in name-mode APIs (AttachWorkspaceUserTags / DetachWorkspaceUserTags). It does not need to be passed in for ID-mode write APIs (UpdateWorkspaceUsersTags / UpdateWorkspaceGroupsTags), and the server ignores it. It is returned in the output parameters of query APIs.</p>
 * @method void setTagName(string $TagName) Set <p>Tag name. Required in name-mode APIs (AttachWorkspaceUserTags / DetachWorkspaceUserTags). It does not need to be passed in for ID-mode write APIs (UpdateWorkspaceUsersTags / UpdateWorkspaceGroupsTags), and the server ignores it. It is returned in the output parameters of query APIs.</p>
 * @method array getValues() Obtain <p>Set of tag values bound to this tag dimension. For the element structure, see TagValueInfo. In ID-mode write APIs, the TagValueId element is required. In name-mode APIs, the TagValue element is required. It is returned in the output parameters of query APIs.</p>
 * @method void setValues(array $Values) Set <p>Set of tag values bound to this tag dimension. For the element structure, see TagValueInfo. In ID-mode write APIs, the TagValueId element is required. In name-mode APIs, the TagValue element is required. It is returned in the output parameters of query APIs.</p>
 */
class UserTagInfo extends AbstractModel
{
    /**
     * @var string <p>Tag dimension ID. Required in ID-mode write APIs (UpdateWorkspaceUsersTags / UpdateWorkspaceGroupsTags). It can be obtained from the Items[].TagId output parameter of the ListTags API, or obtained after creating a tag through CreateTags. It does not need to be passed in for name-mode APIs (AttachWorkspaceUserTags / DetachWorkspaceUserTags). It is returned in the output parameters of query APIs. If the ID does not exist or has been deleted, the API reports the error TagNotExist.</p>
     */
    public $TagId;

    /**
     * @var string <p>Tag name. Required in name-mode APIs (AttachWorkspaceUserTags / DetachWorkspaceUserTags). It does not need to be passed in for ID-mode write APIs (UpdateWorkspaceUsersTags / UpdateWorkspaceGroupsTags), and the server ignores it. It is returned in the output parameters of query APIs.</p>
     */
    public $TagName;

    /**
     * @var array <p>Set of tag values bound to this tag dimension. For the element structure, see TagValueInfo. In ID-mode write APIs, the TagValueId element is required. In name-mode APIs, the TagValue element is required. It is returned in the output parameters of query APIs.</p>
     */
    public $Values;

    /**
     * @param string $TagId <p>Tag dimension ID. Required in ID-mode write APIs (UpdateWorkspaceUsersTags / UpdateWorkspaceGroupsTags). It can be obtained from the Items[].TagId output parameter of the ListTags API, or obtained after creating a tag through CreateTags. It does not need to be passed in for name-mode APIs (AttachWorkspaceUserTags / DetachWorkspaceUserTags). It is returned in the output parameters of query APIs. If the ID does not exist or has been deleted, the API reports the error TagNotExist.</p>
     * @param string $TagName <p>Tag name. Required in name-mode APIs (AttachWorkspaceUserTags / DetachWorkspaceUserTags). It does not need to be passed in for ID-mode write APIs (UpdateWorkspaceUsersTags / UpdateWorkspaceGroupsTags), and the server ignores it. It is returned in the output parameters of query APIs.</p>
     * @param array $Values <p>Set of tag values bound to this tag dimension. For the element structure, see TagValueInfo. In ID-mode write APIs, the TagValueId element is required. In name-mode APIs, the TagValue element is required. It is returned in the output parameters of query APIs.</p>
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
        if (array_key_exists("TagId",$param) and $param["TagId"] !== null) {
            $this->TagId = $param["TagId"];
        }

        if (array_key_exists("TagName",$param) and $param["TagName"] !== null) {
            $this->TagName = $param["TagName"];
        }

        if (array_key_exists("Values",$param) and $param["Values"] !== null) {
            $this->Values = [];
            foreach ($param["Values"] as $key => $value){
                $obj = new TagValueInfo();
                $obj->deserialize($value);
                array_push($this->Values, $obj);
            }
        }
    }
}
