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
namespace TencentCloud\Dts\V20211206\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 
 *
 * @method integer getDumpThread() Obtain 
 * @method void setDumpThread(integer $DumpThread) Set 
 * @method integer getDumpRps() Obtain 
 * @method void setDumpRps(integer $DumpRps) Set 
 * @method integer getLoadThread() Obtain 
 * @method void setLoadThread(integer $LoadThread) Set 
 * @method integer getLoadRps() Obtain 
 * @method void setLoadRps(integer $LoadRps) Set 
 * @method integer getSinkerThread() Obtain 
 * @method void setSinkerThread(integer $SinkerThread) Set 
 * @method integer getLoadBps() Obtain 
 * @method void setLoadBps(integer $LoadBps) Set 
 * @method integer getDstShardCount() Obtain 
 * @method void setDstShardCount(integer $DstShardCount) Set 
 * @method integer getDumpBps() Obtain 
 * @method void setDumpBps(integer $DumpBps) Set 
 * @method integer getSinkerRps() Obtain 
 * @method void setSinkerRps(integer $SinkerRps) Set 
 * @method integer getSinkerBps() Obtain 
 * @method void setSinkerBps(integer $SinkerBps) Set 
 */
class RateLimit extends AbstractModel
{
    /**
     * @var integer 
     */
    public $DumpThread;

    /**
     * @var integer 
     */
    public $DumpRps;

    /**
     * @var integer 
     */
    public $LoadThread;

    /**
     * @var integer 
     */
    public $LoadRps;

    /**
     * @var integer 
     */
    public $SinkerThread;

    /**
     * @var integer 
     */
    public $LoadBps;

    /**
     * @var integer 
     */
    public $DstShardCount;

    /**
     * @var integer 
     */
    public $DumpBps;

    /**
     * @var integer 
     */
    public $SinkerRps;

    /**
     * @var integer 
     */
    public $SinkerBps;

    /**
     * @param integer $DumpThread 
     * @param integer $DumpRps 
     * @param integer $LoadThread 
     * @param integer $LoadRps 
     * @param integer $SinkerThread 
     * @param integer $LoadBps 
     * @param integer $DstShardCount 
     * @param integer $DumpBps 
     * @param integer $SinkerRps 
     * @param integer $SinkerBps 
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
        if (array_key_exists("DumpThread",$param) and $param["DumpThread"] !== null) {
            $this->DumpThread = $param["DumpThread"];
        }

        if (array_key_exists("DumpRps",$param) and $param["DumpRps"] !== null) {
            $this->DumpRps = $param["DumpRps"];
        }

        if (array_key_exists("LoadThread",$param) and $param["LoadThread"] !== null) {
            $this->LoadThread = $param["LoadThread"];
        }

        if (array_key_exists("LoadRps",$param) and $param["LoadRps"] !== null) {
            $this->LoadRps = $param["LoadRps"];
        }

        if (array_key_exists("SinkerThread",$param) and $param["SinkerThread"] !== null) {
            $this->SinkerThread = $param["SinkerThread"];
        }

        if (array_key_exists("LoadBps",$param) and $param["LoadBps"] !== null) {
            $this->LoadBps = $param["LoadBps"];
        }

        if (array_key_exists("DstShardCount",$param) and $param["DstShardCount"] !== null) {
            $this->DstShardCount = $param["DstShardCount"];
        }

        if (array_key_exists("DumpBps",$param) and $param["DumpBps"] !== null) {
            $this->DumpBps = $param["DumpBps"];
        }

        if (array_key_exists("SinkerRps",$param) and $param["SinkerRps"] !== null) {
            $this->SinkerRps = $param["SinkerRps"];
        }

        if (array_key_exists("SinkerBps",$param) and $param["SinkerBps"] !== null) {
            $this->SinkerBps = $param["SinkerBps"];
        }
    }
}
