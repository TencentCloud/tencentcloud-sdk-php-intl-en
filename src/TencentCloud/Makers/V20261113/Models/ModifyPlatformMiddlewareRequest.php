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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyPlatformMiddleware request structure.
 *
 * @method string getZoneId() Obtain <p>Workspace ID.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Workspace ID.</p>
 * @method string getFileName() Obtain <p>Name of the uploaded middleware file.</p>
 * @method void setFileName(string $FileName) Set <p>Name of the uploaded middleware file.</p>
 * @method string getSourceKey() Obtain <p>SourceKey returned by DescribePlatformMiddlewareToken.<br>Before calling this API, make sure to use the above API to query the COS temporary secret key and then upload the middleware content to the platform COS bucket.</p>
 * @method void setSourceKey(string $SourceKey) Set <p>SourceKey returned by DescribePlatformMiddlewareToken.<br>Before calling this API, make sure to use the above API to query the COS temporary secret key and then upload the middleware content to the platform COS bucket.</p>
 */
class ModifyPlatformMiddlewareRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Name of the uploaded middleware file.</p>
     */
    public $FileName;

    /**
     * @var string <p>SourceKey returned by DescribePlatformMiddlewareToken.<br>Before calling this API, make sure to use the above API to query the COS temporary secret key and then upload the middleware content to the platform COS bucket.</p>
     */
    public $SourceKey;

    /**
     * @param string $ZoneId <p>Workspace ID.</p>
     * @param string $FileName <p>Name of the uploaded middleware file.</p>
     * @param string $SourceKey <p>SourceKey returned by DescribePlatformMiddlewareToken.<br>Before calling this API, make sure to use the above API to query the COS temporary secret key and then upload the middleware content to the platform COS bucket.</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("FileName",$param) and $param["FileName"] !== null) {
            $this->FileName = $param["FileName"];
        }

        if (array_key_exists("SourceKey",$param) and $param["SourceKey"] !== null) {
            $this->SourceKey = $param["SourceKey"];
        }
    }
}
