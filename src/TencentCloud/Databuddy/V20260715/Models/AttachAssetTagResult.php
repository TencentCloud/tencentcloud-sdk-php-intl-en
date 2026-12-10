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
 * Tagging result of a single asset.
 *
 * @method boolean getSuccess() Obtain Indicates whether the asset is successfully tagged.
 * @method void setSuccess(boolean $Success) Set Indicates whether the asset is successfully tagged.
 * @method string getMessage() Obtain Error message if failed, empty if succeeded.
 * @method void setMessage(string $Message) Set Error message if failed, empty if succeeded.
 */
class AttachAssetTagResult extends AbstractModel
{
    /**
     * @var boolean Indicates whether the asset is successfully tagged.
     */
    public $Success;

    /**
     * @var string Error message if failed, empty if succeeded.
     */
    public $Message;

    /**
     * @param boolean $Success Indicates whether the asset is successfully tagged.
     * @param string $Message Error message if failed, empty if succeeded.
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
        if (array_key_exists("Success",$param) and $param["Success"] !== null) {
            $this->Success = $param["Success"];
        }

        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }
    }
}
