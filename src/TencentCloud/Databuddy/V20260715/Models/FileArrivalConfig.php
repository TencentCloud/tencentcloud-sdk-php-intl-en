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
 * File arrival trigger information
 *
 * @method string getCosBucket() Obtain <p>COS bucket name where the matched file resides</p><p>Example: dlc-sh-store-139153****</p><p>Optional. If specified, it will be ignored.</p>
 * @method void setCosBucket(string $CosBucket) Set <p>COS bucket name where the matched file resides</p><p>Example: dlc-sh-store-139153****</p><p>Optional. If specified, it will be ignored.</p>
 * @method string getCosRegion() Obtain <p>COS region where the matched file resides</p><p>Example: ap-shanghai</p><p>Optional. If specified, it will be ignored.</p>
 * @method void setCosRegion(string $CosRegion) Set <p>COS region where the matched file resides</p><p>Example: ap-shanghai</p><p>Optional. If specified, it will be ignored.</p>
 * @method string getFileStoragePath() Obtain <p>File storage path</p><p>Example: cosn://dlc-sh-store-139153****/test/</p>
 * @method void setFileStoragePath(string $FileStoragePath) Set <p>File storage path</p><p>Example: cosn://dlc-sh-store-139153****/test/</p>
 * @method string getFileNamePattern() Obtain <p>File name matching rule</p><p>Examples:</p><ul><li>Empty: all files in the current listening scope</li><li><code>*.csv: any file name ending with .csv</code></li><li><code>orders_*.csv: file names starting with orders_ and ending with .csv</code></li><li>orders.csv: exact match of orders.csv</li></ul>
 * @method void setFileNamePattern(string $FileNamePattern) Set <p>File name matching rule</p><p>Examples:</p><ul><li>Empty: all files in the current listening scope</li><li><code>*.csv: any file name ending with .csv</code></li><li><code>orders_*.csv: file names starting with orders_ and ending with .csv</code></li><li>orders.csv: exact match of orders.csv</li></ul>
 * @method boolean getRecursive() Obtain <p>Whether to include subdirectories</p><p>Default value: false</p><p>Whether to recursively match subdirectories. Default value: false</p>
 * @method void setRecursive(boolean $Recursive) Set <p>Whether to include subdirectories</p><p>Default value: false</p><p>Whether to recursively match subdirectories. Default value: false</p>
 * @method string getMinTriggerIntervalTime() Obtain <p>Minimum trigger interval</p><p>Parameter format: number</p><p>Default value: 300</p><p>Unit: second. Default value: 300 seconds (5 minutes). Valid range: 60–86400 seconds (1–1440 minutes). Minimum interval between two triggers. Files that arrive within this interval will not trigger a run until the interval ends.</p>
 * @method void setMinTriggerIntervalTime(string $MinTriggerIntervalTime) Set <p>Minimum trigger interval</p><p>Parameter format: number</p><p>Default value: 300</p><p>Unit: second. Default value: 300 seconds (5 minutes). Valid range: 60–86400 seconds (1–1440 minutes). Minimum interval between two triggers. Files that arrive within this interval will not trigger a run until the interval ends.</p>
 * @method string getBatchWaitTime() Obtain <p>Batch waiting time</p><p>Parameter format: number</p><p>Default value: 120</p><p>Unit: second. Default value: 120 seconds (2 minutes). Valid range: 60–3600 seconds (1–60 minutes). The run is triggered after this period of time following file arrival. If a new file arrives during the waiting period, the timer restarts.</p>
 * @method void setBatchWaitTime(string $BatchWaitTime) Set <p>Batch waiting time</p><p>Parameter format: number</p><p>Default value: 120</p><p>Unit: second. Default value: 120 seconds (2 minutes). Valid range: 60–3600 seconds (1–60 minutes). The run is triggered after this period of time following file arrival. If a new file arrives during the waiting period, the timer restarts.</p>
 */
class FileArrivalConfig extends AbstractModel
{
    /**
     * @var string <p>COS bucket name where the matched file resides</p><p>Example: dlc-sh-store-139153****</p><p>Optional. If specified, it will be ignored.</p>
     */
    public $CosBucket;

    /**
     * @var string <p>COS region where the matched file resides</p><p>Example: ap-shanghai</p><p>Optional. If specified, it will be ignored.</p>
     */
    public $CosRegion;

    /**
     * @var string <p>File storage path</p><p>Example: cosn://dlc-sh-store-139153****/test/</p>
     */
    public $FileStoragePath;

    /**
     * @var string <p>File name matching rule</p><p>Examples:</p><ul><li>Empty: all files in the current listening scope</li><li><code>*.csv: any file name ending with .csv</code></li><li><code>orders_*.csv: file names starting with orders_ and ending with .csv</code></li><li>orders.csv: exact match of orders.csv</li></ul>
     */
    public $FileNamePattern;

    /**
     * @var boolean <p>Whether to include subdirectories</p><p>Default value: false</p><p>Whether to recursively match subdirectories. Default value: false</p>
     */
    public $Recursive;

    /**
     * @var string <p>Minimum trigger interval</p><p>Parameter format: number</p><p>Default value: 300</p><p>Unit: second. Default value: 300 seconds (5 minutes). Valid range: 60–86400 seconds (1–1440 minutes). Minimum interval between two triggers. Files that arrive within this interval will not trigger a run until the interval ends.</p>
     */
    public $MinTriggerIntervalTime;

    /**
     * @var string <p>Batch waiting time</p><p>Parameter format: number</p><p>Default value: 120</p><p>Unit: second. Default value: 120 seconds (2 minutes). Valid range: 60–3600 seconds (1–60 minutes). The run is triggered after this period of time following file arrival. If a new file arrives during the waiting period, the timer restarts.</p>
     */
    public $BatchWaitTime;

    /**
     * @param string $CosBucket <p>COS bucket name where the matched file resides</p><p>Example: dlc-sh-store-139153****</p><p>Optional. If specified, it will be ignored.</p>
     * @param string $CosRegion <p>COS region where the matched file resides</p><p>Example: ap-shanghai</p><p>Optional. If specified, it will be ignored.</p>
     * @param string $FileStoragePath <p>File storage path</p><p>Example: cosn://dlc-sh-store-139153****/test/</p>
     * @param string $FileNamePattern <p>File name matching rule</p><p>Examples:</p><ul><li>Empty: all files in the current listening scope</li><li><code>*.csv: any file name ending with .csv</code></li><li><code>orders_*.csv: file names starting with orders_ and ending with .csv</code></li><li>orders.csv: exact match of orders.csv</li></ul>
     * @param boolean $Recursive <p>Whether to include subdirectories</p><p>Default value: false</p><p>Whether to recursively match subdirectories. Default value: false</p>
     * @param string $MinTriggerIntervalTime <p>Minimum trigger interval</p><p>Parameter format: number</p><p>Default value: 300</p><p>Unit: second. Default value: 300 seconds (5 minutes). Valid range: 60–86400 seconds (1–1440 minutes). Minimum interval between two triggers. Files that arrive within this interval will not trigger a run until the interval ends.</p>
     * @param string $BatchWaitTime <p>Batch waiting time</p><p>Parameter format: number</p><p>Default value: 120</p><p>Unit: second. Default value: 120 seconds (2 minutes). Valid range: 60–3600 seconds (1–60 minutes). The run is triggered after this period of time following file arrival. If a new file arrives during the waiting period, the timer restarts.</p>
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
        if (array_key_exists("CosBucket",$param) and $param["CosBucket"] !== null) {
            $this->CosBucket = $param["CosBucket"];
        }

        if (array_key_exists("CosRegion",$param) and $param["CosRegion"] !== null) {
            $this->CosRegion = $param["CosRegion"];
        }

        if (array_key_exists("FileStoragePath",$param) and $param["FileStoragePath"] !== null) {
            $this->FileStoragePath = $param["FileStoragePath"];
        }

        if (array_key_exists("FileNamePattern",$param) and $param["FileNamePattern"] !== null) {
            $this->FileNamePattern = $param["FileNamePattern"];
        }

        if (array_key_exists("Recursive",$param) and $param["Recursive"] !== null) {
            $this->Recursive = $param["Recursive"];
        }

        if (array_key_exists("MinTriggerIntervalTime",$param) and $param["MinTriggerIntervalTime"] !== null) {
            $this->MinTriggerIntervalTime = $param["MinTriggerIntervalTime"];
        }

        if (array_key_exists("BatchWaitTime",$param) and $param["BatchWaitTime"] !== null) {
            $this->BatchWaitTime = $param["BatchWaitTime"];
        }
    }
}
