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
 * Describes information related to the "Tencent Cloud Observability Platform" service.
 *
 * @method boolean getEnabled() Obtain Indicates whether to enable the [Tencent Cloud Observability Platform](https://www.tencentcloud.com/document/product/248?from_cn_redirect=1) service. Valid values: <br><li>TRUE: Enable the Tencent Cloud Observability Platform service.</li><br><li>FALSE: Do not enable the Tencent Cloud Observability Platform service.</li><br><br>Default value: TRUE.
 * @method void setEnabled(boolean $Enabled) Set Indicates whether to enable the [Tencent Cloud Observability Platform](https://www.tencentcloud.com/document/product/248?from_cn_redirect=1) service. Valid values: <br><li>TRUE: Enable the Tencent Cloud Observability Platform service.</li><br><li>FALSE: Do not enable the Tencent Cloud Observability Platform service.</li><br><br>Default value: TRUE.
 */
class RunMonitorServiceEnabled extends AbstractModel
{
    /**
     * @var boolean Indicates whether to enable the [Tencent Cloud Observability Platform](https://www.tencentcloud.com/document/product/248?from_cn_redirect=1) service. Valid values: <br><li>TRUE: Enable the Tencent Cloud Observability Platform service.</li><br><li>FALSE: Do not enable the Tencent Cloud Observability Platform service.</li><br><br>Default value: TRUE.
     */
    public $Enabled;

    /**
     * @param boolean $Enabled Indicates whether to enable the [Tencent Cloud Observability Platform](https://www.tencentcloud.com/document/product/248?from_cn_redirect=1) service. Valid values: <br><li>TRUE: Enable the Tencent Cloud Observability Platform service.</li><br><li>FALSE: Do not enable the Tencent Cloud Observability Platform service.</li><br><br>Default value: TRUE.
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
        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }
    }
}
