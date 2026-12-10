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
 * Response to the request for obtaining view details.
 *
 * @method ViewInfo getView() Obtain view details
 * @method void setView(ViewInfo $View) Set view details
 */
class GetViewRsp extends AbstractModel
{
    /**
     * @var ViewInfo view details
     */
    public $View;

    /**
     * @param ViewInfo $View view details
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
        if (array_key_exists("View",$param) and $param["View"] !== null) {
            $this->View = new ViewInfo();
            $this->View->deserialize($param["View"]);
        }
    }
}
