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
namespace TencentCloud\Cfs\V20190719\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyFileSystemAutoScaleUpRule request structure.
 *
 * @method string getFileSystemId() Obtain File system ID, which can be obtained through [DescribeCfsFileSystems](https://www.tencentcloud.com/document/product/582/38170?from_cn_redirect=1).
 * @method void setFileSystemId(string $FileSystemId) Set File system ID, which can be obtained through [DescribeCfsFileSystems](https://www.tencentcloud.com/document/product/582/38170?from_cn_redirect=1).
 * @method integer getScaleUpThreshold() Obtain Scale-up threshold. The valid range is 10–90.
 * @method void setScaleUpThreshold(integer $ScaleUpThreshold) Set Scale-up threshold. The valid range is 10–90.
 * @method integer getTargetThreshold() Obtain Target threshold after scale-up. The valid range is 10–90, and this value must be smaller than `ScaleUpThreshold`.
 * @method void setTargetThreshold(integer $TargetThreshold) Set Target threshold after scale-up. The valid range is 10–90, and this value must be smaller than `ScaleUpThreshold`.
 * @method integer getStatus() Obtain Rule status. 0: Disabled; 1: Enabled. If this parameter is not passed, the original status is retained.
 * @method void setStatus(integer $Status) Set Rule status. 0: Disabled; 1: Enabled. If this parameter is not passed, the original status is retained.
 */
class ModifyFileSystemAutoScaleUpRuleRequest extends AbstractModel
{
    /**
     * @var string File system ID, which can be obtained through [DescribeCfsFileSystems](https://www.tencentcloud.com/document/product/582/38170?from_cn_redirect=1).
     */
    public $FileSystemId;

    /**
     * @var integer Scale-up threshold. The valid range is 10–90.
     */
    public $ScaleUpThreshold;

    /**
     * @var integer Target threshold after scale-up. The valid range is 10–90, and this value must be smaller than `ScaleUpThreshold`.
     */
    public $TargetThreshold;

    /**
     * @var integer Rule status. 0: Disabled; 1: Enabled. If this parameter is not passed, the original status is retained.
     */
    public $Status;

    /**
     * @param string $FileSystemId File system ID, which can be obtained through [DescribeCfsFileSystems](https://www.tencentcloud.com/document/product/582/38170?from_cn_redirect=1).
     * @param integer $ScaleUpThreshold Scale-up threshold. The valid range is 10–90.
     * @param integer $TargetThreshold Target threshold after scale-up. The valid range is 10–90, and this value must be smaller than `ScaleUpThreshold`.
     * @param integer $Status Rule status. 0: Disabled; 1: Enabled. If this parameter is not passed, the original status is retained.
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
        if (array_key_exists("FileSystemId",$param) and $param["FileSystemId"] !== null) {
            $this->FileSystemId = $param["FileSystemId"];
        }

        if (array_key_exists("ScaleUpThreshold",$param) and $param["ScaleUpThreshold"] !== null) {
            $this->ScaleUpThreshold = $param["ScaleUpThreshold"];
        }

        if (array_key_exists("TargetThreshold",$param) and $param["TargetThreshold"] !== null) {
            $this->TargetThreshold = $param["TargetThreshold"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }
    }
}
