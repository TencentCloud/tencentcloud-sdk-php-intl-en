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
namespace TencentCloud\Thpc\V20230321\Models;
use TencentCloud\Common\AbstractModel;

/**
 * TerminateWorkspaces request structure.
 *
 * @method array getSpaceIds() Obtain Workspace ID
 * @method void setSpaceIds(array $SpaceIds) Set Workspace ID
 * @method boolean getReleasePrepaidDataDisks() Obtain Releases the monthly-subscribed data disks attached to the workspace. true indicates that the monthly-subscribed data disks are released when the workspace is terminated, and false indicates that only the workspace is terminated.</p>
 * @method void setReleasePrepaidDataDisks(boolean $ReleasePrepaidDataDisks) Set Releases the monthly-subscribed data disks attached to the workspace. true indicates that the monthly-subscribed data disks are released when the workspace is terminated, and false indicates that only the workspace is terminated.</p>
 */
class TerminateWorkspacesRequest extends AbstractModel
{
    /**
     * @var array Workspace ID
     */
    public $SpaceIds;

    /**
     * @var boolean Releases the monthly-subscribed data disks attached to the workspace. true indicates that the monthly-subscribed data disks are released when the workspace is terminated, and false indicates that only the workspace is terminated.</p>
     */
    public $ReleasePrepaidDataDisks;

    /**
     * @param array $SpaceIds Workspace ID
     * @param boolean $ReleasePrepaidDataDisks Releases the monthly-subscribed data disks attached to the workspace. true indicates that the monthly-subscribed data disks are released when the workspace is terminated, and false indicates that only the workspace is terminated.</p>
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
        if (array_key_exists("SpaceIds",$param) and $param["SpaceIds"] !== null) {
            $this->SpaceIds = $param["SpaceIds"];
        }

        if (array_key_exists("ReleasePrepaidDataDisks",$param) and $param["ReleasePrepaidDataDisks"] !== null) {
            $this->ReleasePrepaidDataDisks = $param["ReleasePrepaidDataDisks"];
        }
    }
}
