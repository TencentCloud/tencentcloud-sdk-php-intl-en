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
namespace TencentCloud\Vod\V20240718\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyIncrementalMigrationStrategy request structure.
 *
 * @method integer getSubAppId() Obtain <b>Video-on-demand (VOD) [Professional Edition](https://www.tencentcloud.com/document/product/266/115396?from_cn_redirect=1) [application](https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1) ID.</b>
 * @method void setSubAppId(integer $SubAppId) Set <b>Video-on-demand (VOD) [Professional Edition](https://www.tencentcloud.com/document/product/266/115396?from_cn_redirect=1) [application](https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1) ID.</b>
 * @method string getBucketId() Obtain Bucket ID for policy enforcement.
 * @method void setBucketId(string $BucketId) Set Bucket ID for policy enforcement.
 * @method string getStrategyId() Obtain Incremental migration policy ID.
 * @method void setStrategyId(string $StrategyId) Set Incremental migration policy ID.
 * @method string getStrategyName() Obtain Policy Name. If not filled or filled with an empty string, do not modify.
 * @method void setStrategyName(string $StrategyName) Set Policy Name. If not filled or filled with an empty string, do not modify.
 * @method string getOriginType() Obtain Origin server type. Valid values: <li>HTTP: HTTP origin.</li> If left blank or filled with an empty string, no modification will be made.
 * @method void setOriginType(string $OriginType) Set Origin server type. Valid values: <li>HTTP: HTTP origin.</li> If left blank or filled with an empty string, no modification will be made.
 * @method IncrementalMigrationHttpOriginConfig getHttpOriginConfig() Obtain HTTP origin server configuration, unchanged by default if left blank.
 * @method void setHttpOriginConfig(IncrementalMigrationHttpOriginConfig $HttpOriginConfig) Set HTTP origin server configuration, unchanged by default if left blank.
 */
class ModifyIncrementalMigrationStrategyRequest extends AbstractModel
{
    /**
     * @var integer <b>Video-on-demand (VOD) [Professional Edition](https://www.tencentcloud.com/document/product/266/115396?from_cn_redirect=1) [application](https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1) ID.</b>
     */
    public $SubAppId;

    /**
     * @var string Bucket ID for policy enforcement.
     */
    public $BucketId;

    /**
     * @var string Incremental migration policy ID.
     */
    public $StrategyId;

    /**
     * @var string Policy Name. If not filled or filled with an empty string, do not modify.
     */
    public $StrategyName;

    /**
     * @var string Origin server type. Valid values: <li>HTTP: HTTP origin.</li> If left blank or filled with an empty string, no modification will be made.
     */
    public $OriginType;

    /**
     * @var IncrementalMigrationHttpOriginConfig HTTP origin server configuration, unchanged by default if left blank.
     */
    public $HttpOriginConfig;

    /**
     * @param integer $SubAppId <b>Video-on-demand (VOD) [Professional Edition](https://www.tencentcloud.com/document/product/266/115396?from_cn_redirect=1) [application](https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1) ID.</b>
     * @param string $BucketId Bucket ID for policy enforcement.
     * @param string $StrategyId Incremental migration policy ID.
     * @param string $StrategyName Policy Name. If not filled or filled with an empty string, do not modify.
     * @param string $OriginType Origin server type. Valid values: <li>HTTP: HTTP origin.</li> If left blank or filled with an empty string, no modification will be made.
     * @param IncrementalMigrationHttpOriginConfig $HttpOriginConfig HTTP origin server configuration, unchanged by default if left blank.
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
        if (array_key_exists("SubAppId",$param) and $param["SubAppId"] !== null) {
            $this->SubAppId = $param["SubAppId"];
        }

        if (array_key_exists("BucketId",$param) and $param["BucketId"] !== null) {
            $this->BucketId = $param["BucketId"];
        }

        if (array_key_exists("StrategyId",$param) and $param["StrategyId"] !== null) {
            $this->StrategyId = $param["StrategyId"];
        }

        if (array_key_exists("StrategyName",$param) and $param["StrategyName"] !== null) {
            $this->StrategyName = $param["StrategyName"];
        }

        if (array_key_exists("OriginType",$param) and $param["OriginType"] !== null) {
            $this->OriginType = $param["OriginType"];
        }

        if (array_key_exists("HttpOriginConfig",$param) and $param["HttpOriginConfig"] !== null) {
            $this->HttpOriginConfig = new IncrementalMigrationHttpOriginConfig();
            $this->HttpOriginConfig->deserialize($param["HttpOriginConfig"]);
        }
    }
}
