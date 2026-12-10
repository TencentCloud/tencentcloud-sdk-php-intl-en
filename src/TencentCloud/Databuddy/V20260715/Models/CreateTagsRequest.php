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
 * CreateTags request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID (required)</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID (required)</p>
 * @method array getTags() Obtain <p>List of tags to create (required)</p>
 * @method void setTags(array $Tags) Set <p>List of tags to create (required)</p>
 * @method string getSource() Obtain <p>Request source (optional, internal identifier, not required for external calls)</p>
 * @method void setSource(string $Source) Set <p>Request source (optional, internal identifier, not required for external calls)</p>
 * @method boolean getShared() Obtain <p>Whether the tag is shared across tenants (optional, default: false). true = shared across workspaces; false = private to the current workspace</p>
 * @method void setShared(boolean $Shared) Set <p>Whether the tag is shared across tenants (optional, default: false). true = shared across workspaces; false = private to the current workspace</p>
 */
class CreateTagsRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID (required)</p>
     */
    public $WorkspaceId;

    /**
     * @var array <p>List of tags to create (required)</p>
     */
    public $Tags;

    /**
     * @var string <p>Request source (optional, internal identifier, not required for external calls)</p>
     */
    public $Source;

    /**
     * @var boolean <p>Whether the tag is shared across tenants (optional, default: false). true = shared across workspaces; false = private to the current workspace</p>
     */
    public $Shared;

    /**
     * @param string $WorkspaceId <p>Workspace ID (required)</p>
     * @param array $Tags <p>List of tags to create (required)</p>
     * @param string $Source <p>Request source (optional, internal identifier, not required for external calls)</p>
     * @param boolean $Shared <p>Whether the tag is shared across tenants (optional, default: false). true = shared across workspaces; false = private to the current workspace</p>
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

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new CreateTagInfo();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }

        if (array_key_exists("Shared",$param) and $param["Shared"] !== null) {
            $this->Shared = $param["Shared"];
        }
    }
}
