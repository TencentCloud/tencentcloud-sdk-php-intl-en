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
 * Permission information of the analysis space (for UI display only, not for authentication). Calculated and backfilled by ACL v2 in real time. If the permission service is abnormal, this parameter is null, and the frontend should fall back to the minimum permission.
 *
 * @method string getPermission() Obtain Coarse-grained permission. Valid values: USE=use permission, EDIT=edit permission, MANAGE=manage permission.
 * @method void setPermission(string $Permission) Set Coarse-grained permission. Valid values: USE=use permission, EDIT=edit permission, MANAGE=manage permission.
 * @method array getAuthList() Obtain List of fine-grained permission points (currently an empty array).
 * @method void setAuthList(array $AuthList) Set List of fine-grained permission points (currently an empty array).
 */
class AnalysisSpacePermissionInfo extends AbstractModel
{
    /**
     * @var string Coarse-grained permission. Valid values: USE=use permission, EDIT=edit permission, MANAGE=manage permission.
     */
    public $Permission;

    /**
     * @var array List of fine-grained permission points (currently an empty array).
     */
    public $AuthList;

    /**
     * @param string $Permission Coarse-grained permission. Valid values: USE=use permission, EDIT=edit permission, MANAGE=manage permission.
     * @param array $AuthList List of fine-grained permission points (currently an empty array).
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
        if (array_key_exists("Permission",$param) and $param["Permission"] !== null) {
            $this->Permission = $param["Permission"];
        }

        if (array_key_exists("AuthList",$param) and $param["AuthList"] !== null) {
            $this->AuthList = $param["AuthList"];
        }
    }
}
