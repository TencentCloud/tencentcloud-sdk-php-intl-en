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
 * Tag value information
 *
 * @method string getTagValueId() Obtain <p>Tag value ID. Required in ID-mode write APIs (UpdateWorkspaceUsersTags / UpdateWorkspaceGroupsTags). It can be obtained from the TagValues[].TagValueId output parameter of the ListTags API, or after creating tag values through CreateTagValues. It is not required in name-mode APIs (AttachWorkspaceUserTags / DetachWorkspaceUserTags). It is returned in query API outputs. If the ID does not exist or has been deleted, the API reports an error: TagValueNotExist.</p>
 * @method void setTagValueId(string $TagValueId) Set <p>Tag value ID. Required in ID-mode write APIs (UpdateWorkspaceUsersTags / UpdateWorkspaceGroupsTags). It can be obtained from the TagValues[].TagValueId output parameter of the ListTags API, or after creating tag values through CreateTagValues. It is not required in name-mode APIs (AttachWorkspaceUserTags / DetachWorkspaceUserTags). It is returned in query API outputs. If the ID does not exist or has been deleted, the API reports an error: TagValueNotExist.</p>
 * @method string getTagValue() Obtain <p>Tag value content. Required in name-mode APIs (AttachWorkspaceUserTags / DetachWorkspaceUserTags). It is not required in ID-mode write APIs (UpdateWorkspaceUsersTags / UpdateWorkspaceGroupsTags) and is ignored by the server. It is returned in query API outputs.</p>
 * @method void setTagValue(string $TagValue) Set <p>Tag value content. Required in name-mode APIs (AttachWorkspaceUserTags / DetachWorkspaceUserTags). It is not required in ID-mode write APIs (UpdateWorkspaceUsersTags / UpdateWorkspaceGroupsTags) and is ignored by the server. It is returned in query API outputs.</p>
 * @method integer getSource() Obtain <p>Tag source. Valid values: 0=unspecified, 1=directly bound to user, 2=inherited from user group, 3=both. This parameter is returned only in query API outputs. It is not required in any write APIs and is ignored by the server.</p>
 * @method void setSource(integer $Source) Set <p>Tag source. Valid values: 0=unspecified, 1=directly bound to user, 2=inherited from user group, 3=both. This parameter is returned only in query API outputs. It is not required in any write APIs and is ignored by the server.</p>
 * @method array getGroupNames() Obtain <p>List of user group names from which the tag is inherited (empty when Source=1, indicating the tag is directly bound to the user). This parameter is returned only in query API outputs. It is not required in any write APIs and is ignored by the server.</p>
 * @method void setGroupNames(array $GroupNames) Set <p>List of user group names from which the tag is inherited (empty when Source=1, indicating the tag is directly bound to the user). This parameter is returned only in query API outputs. It is not required in any write APIs and is ignored by the server.</p>
 */
class TagValueInfo extends AbstractModel
{
    /**
     * @var string <p>Tag value ID. Required in ID-mode write APIs (UpdateWorkspaceUsersTags / UpdateWorkspaceGroupsTags). It can be obtained from the TagValues[].TagValueId output parameter of the ListTags API, or after creating tag values through CreateTagValues. It is not required in name-mode APIs (AttachWorkspaceUserTags / DetachWorkspaceUserTags). It is returned in query API outputs. If the ID does not exist or has been deleted, the API reports an error: TagValueNotExist.</p>
     */
    public $TagValueId;

    /**
     * @var string <p>Tag value content. Required in name-mode APIs (AttachWorkspaceUserTags / DetachWorkspaceUserTags). It is not required in ID-mode write APIs (UpdateWorkspaceUsersTags / UpdateWorkspaceGroupsTags) and is ignored by the server. It is returned in query API outputs.</p>
     */
    public $TagValue;

    /**
     * @var integer <p>Tag source. Valid values: 0=unspecified, 1=directly bound to user, 2=inherited from user group, 3=both. This parameter is returned only in query API outputs. It is not required in any write APIs and is ignored by the server.</p>
     */
    public $Source;

    /**
     * @var array <p>List of user group names from which the tag is inherited (empty when Source=1, indicating the tag is directly bound to the user). This parameter is returned only in query API outputs. It is not required in any write APIs and is ignored by the server.</p>
     */
    public $GroupNames;

    /**
     * @param string $TagValueId <p>Tag value ID. Required in ID-mode write APIs (UpdateWorkspaceUsersTags / UpdateWorkspaceGroupsTags). It can be obtained from the TagValues[].TagValueId output parameter of the ListTags API, or after creating tag values through CreateTagValues. It is not required in name-mode APIs (AttachWorkspaceUserTags / DetachWorkspaceUserTags). It is returned in query API outputs. If the ID does not exist or has been deleted, the API reports an error: TagValueNotExist.</p>
     * @param string $TagValue <p>Tag value content. Required in name-mode APIs (AttachWorkspaceUserTags / DetachWorkspaceUserTags). It is not required in ID-mode write APIs (UpdateWorkspaceUsersTags / UpdateWorkspaceGroupsTags) and is ignored by the server. It is returned in query API outputs.</p>
     * @param integer $Source <p>Tag source. Valid values: 0=unspecified, 1=directly bound to user, 2=inherited from user group, 3=both. This parameter is returned only in query API outputs. It is not required in any write APIs and is ignored by the server.</p>
     * @param array $GroupNames <p>List of user group names from which the tag is inherited (empty when Source=1, indicating the tag is directly bound to the user). This parameter is returned only in query API outputs. It is not required in any write APIs and is ignored by the server.</p>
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
        if (array_key_exists("TagValueId",$param) and $param["TagValueId"] !== null) {
            $this->TagValueId = $param["TagValueId"];
        }

        if (array_key_exists("TagValue",$param) and $param["TagValue"] !== null) {
            $this->TagValue = $param["TagValue"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }

        if (array_key_exists("GroupNames",$param) and $param["GroupNames"] !== null) {
            $this->GroupNames = $param["GroupNames"];
        }
    }
}
