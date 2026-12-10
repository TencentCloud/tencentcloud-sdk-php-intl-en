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
 * FeatureLookup
 *
 * @method string getTableName() Obtain Full name of the feature table.
 * @method void setTableName(string $TableName) Set Full name of the feature table.
 * @method array getLookupKey() Obtain Association key.
 * @method void setLookupKey(array $LookupKey) Set Association key.
 * @method string getTimestampLookupKey() Obtain Timestamp association key.
 * @method void setTimestampLookupKey(string $TimestampLookupKey) Set Timestamp association key.
 * @method array getFeatureNames() Obtain List of feature column names.
 * @method void setFeatureNames(array $FeatureNames) Set List of feature column names.
 */
class FeatureLookup extends AbstractModel
{
    /**
     * @var string Full name of the feature table.
     */
    public $TableName;

    /**
     * @var array Association key.
     */
    public $LookupKey;

    /**
     * @var string Timestamp association key.
     */
    public $TimestampLookupKey;

    /**
     * @var array List of feature column names.
     */
    public $FeatureNames;

    /**
     * @param string $TableName Full name of the feature table.
     * @param array $LookupKey Association key.
     * @param string $TimestampLookupKey Timestamp association key.
     * @param array $FeatureNames List of feature column names.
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
        if (array_key_exists("TableName",$param) and $param["TableName"] !== null) {
            $this->TableName = $param["TableName"];
        }

        if (array_key_exists("LookupKey",$param) and $param["LookupKey"] !== null) {
            $this->LookupKey = $param["LookupKey"];
        }

        if (array_key_exists("TimestampLookupKey",$param) and $param["TimestampLookupKey"] !== null) {
            $this->TimestampLookupKey = $param["TimestampLookupKey"];
        }

        if (array_key_exists("FeatureNames",$param) and $param["FeatureNames"] !== null) {
            $this->FeatureNames = $param["FeatureNames"];
        }
    }
}
