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
 * Incremental migration policy information.
 *
 * @method string getStrategyId() Obtain Policy ID.
 * @method void setStrategyId(string $StrategyId) Set Policy ID.
 * @method string getStrategyName() Obtain Policy name.
 * @method void setStrategyName(string $StrategyName) Set Policy name.
 * @method integer getSubAppId() Obtain <b>Application ID of the on-demand video Pro Edition with policy enforcement.</b>
 * @method void setSubAppId(integer $SubAppId) Set <b>Application ID of the on-demand video Pro Edition with policy enforcement.</b>
 * @method string getBucketId() Obtain Bucket ID for policy enforcement.
 * @method void setBucketId(string $BucketId) Set Bucket ID for policy enforcement.
 * @method string getOriginType() Obtain Origin server type. Valid values: <li>HTTP: HTTP origin.</li>
 * @method void setOriginType(string $OriginType) Set Origin server type. Valid values: <li>HTTP: HTTP origin.</li>
 * @method IncrementalMigrationHttpOriginConfig getHttpOriginConfig() Obtain Origin server configuration.
 * @method void setHttpOriginConfig(IncrementalMigrationHttpOriginConfig $HttpOriginConfig) Set Origin server configuration.
 */
class IncrementalMigrationStrategyInfo extends AbstractModel
{
    /**
     * @var string Policy ID.
     */
    public $StrategyId;

    /**
     * @var string Policy name.
     */
    public $StrategyName;

    /**
     * @var integer <b>Application ID of the on-demand video Pro Edition with policy enforcement.</b>
     */
    public $SubAppId;

    /**
     * @var string Bucket ID for policy enforcement.
     */
    public $BucketId;

    /**
     * @var string Origin server type. Valid values: <li>HTTP: HTTP origin.</li>
     */
    public $OriginType;

    /**
     * @var IncrementalMigrationHttpOriginConfig Origin server configuration.
     */
    public $HttpOriginConfig;

    /**
     * @param string $StrategyId Policy ID.
     * @param string $StrategyName Policy name.
     * @param integer $SubAppId <b>Application ID of the on-demand video Pro Edition with policy enforcement.</b>
     * @param string $BucketId Bucket ID for policy enforcement.
     * @param string $OriginType Origin server type. Valid values: <li>HTTP: HTTP origin.</li>
     * @param IncrementalMigrationHttpOriginConfig $HttpOriginConfig Origin server configuration.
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
        if (array_key_exists("StrategyId",$param) and $param["StrategyId"] !== null) {
            $this->StrategyId = $param["StrategyId"];
        }

        if (array_key_exists("StrategyName",$param) and $param["StrategyName"] !== null) {
            $this->StrategyName = $param["StrategyName"];
        }

        if (array_key_exists("SubAppId",$param) and $param["SubAppId"] !== null) {
            $this->SubAppId = $param["SubAppId"];
        }

        if (array_key_exists("BucketId",$param) and $param["BucketId"] !== null) {
            $this->BucketId = $param["BucketId"];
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
