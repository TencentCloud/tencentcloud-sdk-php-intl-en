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
 * Response to creating a data directory.
 *
 * @method string getCatalogId() Obtain id of the newly created data directory.
 * @method void setCatalogId(string $CatalogId) Set id of the newly created data directory.
 * @method boolean getMetaCollectTaskConfigured() Obtain Indicates whether the collection task is configured properly. The value is `true` only when the task is confirmed to be persisted; it is `false` when the task is not enabled, fails to be created, or cannot be confirmed. This field does not include the first execution result, and the directory creation result is not affected by this field.
 * @method void setMetaCollectTaskConfigured(boolean $MetaCollectTaskConfigured) Set Indicates whether the collection task is configured properly. The value is `true` only when the task is confirmed to be persisted; it is `false` when the task is not enabled, fails to be created, or cannot be confirmed. This field does not include the first execution result, and the directory creation result is not affected by this field.
 */
class CreateCatalogRsp extends AbstractModel
{
    /**
     * @var string id of the newly created data directory.
     */
    public $CatalogId;

    /**
     * @var boolean Indicates whether the collection task is configured properly. The value is `true` only when the task is confirmed to be persisted; it is `false` when the task is not enabled, fails to be created, or cannot be confirmed. This field does not include the first execution result, and the directory creation result is not affected by this field.
     */
    public $MetaCollectTaskConfigured;

    /**
     * @param string $CatalogId id of the newly created data directory.
     * @param boolean $MetaCollectTaskConfigured Indicates whether the collection task is configured properly. The value is `true` only when the task is confirmed to be persisted; it is `false` when the task is not enabled, fails to be created, or cannot be confirmed. This field does not include the first execution result, and the directory creation result is not affected by this field.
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
        if (array_key_exists("CatalogId",$param) and $param["CatalogId"] !== null) {
            $this->CatalogId = $param["CatalogId"];
        }

        if (array_key_exists("MetaCollectTaskConfigured",$param) and $param["MetaCollectTaskConfigured"] !== null) {
            $this->MetaCollectTaskConfigured = $param["MetaCollectTaskConfigured"];
        }
    }
}
