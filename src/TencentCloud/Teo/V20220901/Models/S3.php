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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Configuration information for shipping real-time logs to an AWS S3-compatible bucket.
 *
 * @method string getEndpoint() Obtain URL that does not include the bucket name or path, for example: `https://storage.googleapis.com`, `https://s3.ap-northeast-2.amazonaws.com`, `https://cos.ap-nanjing.myqcloud.com`.
 * @method void setEndpoint(string $Endpoint) Set URL that does not include the bucket name or path, for example: `https://storage.googleapis.com`, `https://s3.ap-northeast-2.amazonaws.com`, `https://cos.ap-nanjing.myqcloud.com`.
 * @method string getRegion() Obtain Region where the bucket resides, for example: `ap-northeast-2`.
 * @method void setRegion(string $Region) Set Region where the bucket resides, for example: `ap-northeast-2`.
 * @method string getBucket() Obtain Bucket name and log storage directory, for example: `your_bucket_name/EO-logs/`. If the directory does not exist in the bucket, it will be created automatically.
 * @method void setBucket(string $Bucket) Set Bucket name and log storage directory, for example: `your_bucket_name/EO-logs/`. If the directory does not exist in the bucket, it will be created automatically.
 * @method string getAccessId() Obtain Access Key ID used to access the bucket.
 * @method void setAccessId(string $AccessId) Set Access Key ID used to access the bucket.
 * @method string getAccessKey() Obtain secret key used to access the bucket.
 * @method void setAccessKey(string $AccessKey) Set secret key used to access the bucket.
 * @method string getCompressType() Obtain Data compression type. Valid values: <li> gzip: gzip compression.</li>If this parameter is not specified, compression is not enabled.
 * @method void setCompressType(string $CompressType) Set Data compression type. Valid values: <li> gzip: gzip compression.</li>If this parameter is not specified, compression is not enabled.
 */
class S3 extends AbstractModel
{
    /**
     * @var string URL that does not include the bucket name or path, for example: `https://storage.googleapis.com`, `https://s3.ap-northeast-2.amazonaws.com`, `https://cos.ap-nanjing.myqcloud.com`.
     */
    public $Endpoint;

    /**
     * @var string Region where the bucket resides, for example: `ap-northeast-2`.
     */
    public $Region;

    /**
     * @var string Bucket name and log storage directory, for example: `your_bucket_name/EO-logs/`. If the directory does not exist in the bucket, it will be created automatically.
     */
    public $Bucket;

    /**
     * @var string Access Key ID used to access the bucket.
     */
    public $AccessId;

    /**
     * @var string secret key used to access the bucket.
     */
    public $AccessKey;

    /**
     * @var string Data compression type. Valid values: <li> gzip: gzip compression.</li>If this parameter is not specified, compression is not enabled.
     */
    public $CompressType;

    /**
     * @param string $Endpoint URL that does not include the bucket name or path, for example: `https://storage.googleapis.com`, `https://s3.ap-northeast-2.amazonaws.com`, `https://cos.ap-nanjing.myqcloud.com`.
     * @param string $Region Region where the bucket resides, for example: `ap-northeast-2`.
     * @param string $Bucket Bucket name and log storage directory, for example: `your_bucket_name/EO-logs/`. If the directory does not exist in the bucket, it will be created automatically.
     * @param string $AccessId Access Key ID used to access the bucket.
     * @param string $AccessKey secret key used to access the bucket.
     * @param string $CompressType Data compression type. Valid values: <li> gzip: gzip compression.</li>If this parameter is not specified, compression is not enabled.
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
        if (array_key_exists("Endpoint",$param) and $param["Endpoint"] !== null) {
            $this->Endpoint = $param["Endpoint"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("Bucket",$param) and $param["Bucket"] !== null) {
            $this->Bucket = $param["Bucket"];
        }

        if (array_key_exists("AccessId",$param) and $param["AccessId"] !== null) {
            $this->AccessId = $param["AccessId"];
        }

        if (array_key_exists("AccessKey",$param) and $param["AccessKey"] !== null) {
            $this->AccessKey = $param["AccessKey"];
        }

        if (array_key_exists("CompressType",$param) and $param["CompressType"] !== null) {
            $this->CompressType = $param["CompressType"];
        }
    }
}
