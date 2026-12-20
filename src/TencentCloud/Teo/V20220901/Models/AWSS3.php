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
 * AWS S3 destination information. Authorize EdgeOne to ship real-time logs to your AWS S3 bucket through an IAM role + External ID, without providing long-term access keys. For details, see [Shipping to AWS S3](https://www.tencentcloud.com/document/product/1552/96007?from_cn_redirect=1).
 *
 * @method string getEndpoint() Obtain <p>Service endpoint domain name corresponding to the AWS S3 bucket. For valid values, see <a href="https://docs.aws.amazon.com/zh_cn/general/latest/gr/rande.html#regional-endpoints">AWS service endpoints</a>. For example: s3.us-west-2.amazonaws.com.</p>
 * @method void setEndpoint(string $Endpoint) Set <p>Service endpoint domain name corresponding to the AWS S3 bucket. For valid values, see <a href="https://docs.aws.amazon.com/zh_cn/general/latest/gr/rande.html#regional-endpoints">AWS service endpoints</a>. For example: s3.us-west-2.amazonaws.com.</p>
 * @method string getBucketName() Obtain <p>Name of the AWS S3 bucket. You can view the bucket name in the Buckets list in the AWS S3 console.<br>The name must be 3–63 characters in length, and can contain only lowercase letters, digits, periods (.), and hyphens (-). It must start and end with a letter or digit.</p>
 * @method void setBucketName(string $BucketName) Set <p>Name of the AWS S3 bucket. You can view the bucket name in the Buckets list in the AWS S3 console.<br>The name must be 3–63 characters in length, and can contain only lowercase letters, digits, periods (.), and hyphens (-). It must start and end with a letter or digit.</p>
 * @method string getPath() Obtain <p>Directory path in the AWS S3 bucket where log files are stored. Use <code>/</code> as the separator to create multi-level directories. Relative path segments such as <code>./..</code> are not allowed. The total path length cannot exceed 1024 bytes.<br>If the directory path exists, it will be used directly. If it does not exist, it will be created automatically.<br>Directory names can contain only letters, digits, and <code>!-_.*&#39;()</code>.<br>Example: <code>eo-logs/l7-access-logs</code>.</p>
 * @method void setPath(string $Path) Set <p>Directory path in the AWS S3 bucket where log files are stored. Use <code>/</code> as the separator to create multi-level directories. Relative path segments such as <code>./..</code> are not allowed. The total path length cannot exceed 1024 bytes.<br>If the directory path exists, it will be used directly. If it does not exist, it will be created automatically.<br>Directory names can contain only letters, digits, and <code>!-_.*&#39;()</code>.<br>Example: <code>eo-logs/l7-access-logs</code>.</p>
 * @method string getRoleARN() Obtain <p>ARN of the IAM role that authorizes EdgeOne to access the AWS S3 bucket.<br>You need to first create an IAM role in your AWS account that grants EdgeOne write permissions (for creation details, see <a href="https://www.tencentcloud.com/document/product/1552/96007?from_cn_redirect=1">Shipping to AWS S3</a>). After creation, you can view and copy the ARN of the role at the top of the role details page in the AWS IAM console.<br>Example: <code>arn:aws:iam::123456789012:role/eo-logs</code>.</p>
 * @method void setRoleARN(string $RoleARN) Set <p>ARN of the IAM role that authorizes EdgeOne to access the AWS S3 bucket.<br>You need to first create an IAM role in your AWS account that grants EdgeOne write permissions (for creation details, see <a href="https://www.tencentcloud.com/document/product/1552/96007?from_cn_redirect=1">Shipping to AWS S3</a>). After creation, you can view and copy the ARN of the role at the top of the role details page in the AWS IAM console.<br>Example: <code>arn:aws:iam::123456789012:role/eo-logs</code>.</p>
 * @method string getCompressType() Obtain <p>Data compression type. Valid values: <ul><li> gzip: gzip compression.</li></ul>If this parameter is not specified, compression is not enabled.</p>
 * @method void setCompressType(string $CompressType) Set <p>Data compression type. Valid values: <ul><li> gzip: gzip compression.</li></ul>If this parameter is not specified, compression is not enabled.</p>
 */
class AWSS3 extends AbstractModel
{
    /**
     * @var string <p>Service endpoint domain name corresponding to the AWS S3 bucket. For valid values, see <a href="https://docs.aws.amazon.com/zh_cn/general/latest/gr/rande.html#regional-endpoints">AWS service endpoints</a>. For example: s3.us-west-2.amazonaws.com.</p>
     */
    public $Endpoint;

    /**
     * @var string <p>Name of the AWS S3 bucket. You can view the bucket name in the Buckets list in the AWS S3 console.<br>The name must be 3–63 characters in length, and can contain only lowercase letters, digits, periods (.), and hyphens (-). It must start and end with a letter or digit.</p>
     */
    public $BucketName;

    /**
     * @var string <p>Directory path in the AWS S3 bucket where log files are stored. Use <code>/</code> as the separator to create multi-level directories. Relative path segments such as <code>./..</code> are not allowed. The total path length cannot exceed 1024 bytes.<br>If the directory path exists, it will be used directly. If it does not exist, it will be created automatically.<br>Directory names can contain only letters, digits, and <code>!-_.*&#39;()</code>.<br>Example: <code>eo-logs/l7-access-logs</code>.</p>
     */
    public $Path;

    /**
     * @var string <p>ARN of the IAM role that authorizes EdgeOne to access the AWS S3 bucket.<br>You need to first create an IAM role in your AWS account that grants EdgeOne write permissions (for creation details, see <a href="https://www.tencentcloud.com/document/product/1552/96007?from_cn_redirect=1">Shipping to AWS S3</a>). After creation, you can view and copy the ARN of the role at the top of the role details page in the AWS IAM console.<br>Example: <code>arn:aws:iam::123456789012:role/eo-logs</code>.</p>
     */
    public $RoleARN;

    /**
     * @var string <p>Data compression type. Valid values: <ul><li> gzip: gzip compression.</li></ul>If this parameter is not specified, compression is not enabled.</p>
     */
    public $CompressType;

    /**
     * @param string $Endpoint <p>Service endpoint domain name corresponding to the AWS S3 bucket. For valid values, see <a href="https://docs.aws.amazon.com/zh_cn/general/latest/gr/rande.html#regional-endpoints">AWS service endpoints</a>. For example: s3.us-west-2.amazonaws.com.</p>
     * @param string $BucketName <p>Name of the AWS S3 bucket. You can view the bucket name in the Buckets list in the AWS S3 console.<br>The name must be 3–63 characters in length, and can contain only lowercase letters, digits, periods (.), and hyphens (-). It must start and end with a letter or digit.</p>
     * @param string $Path <p>Directory path in the AWS S3 bucket where log files are stored. Use <code>/</code> as the separator to create multi-level directories. Relative path segments such as <code>./..</code> are not allowed. The total path length cannot exceed 1024 bytes.<br>If the directory path exists, it will be used directly. If it does not exist, it will be created automatically.<br>Directory names can contain only letters, digits, and <code>!-_.*&#39;()</code>.<br>Example: <code>eo-logs/l7-access-logs</code>.</p>
     * @param string $RoleARN <p>ARN of the IAM role that authorizes EdgeOne to access the AWS S3 bucket.<br>You need to first create an IAM role in your AWS account that grants EdgeOne write permissions (for creation details, see <a href="https://www.tencentcloud.com/document/product/1552/96007?from_cn_redirect=1">Shipping to AWS S3</a>). After creation, you can view and copy the ARN of the role at the top of the role details page in the AWS IAM console.<br>Example: <code>arn:aws:iam::123456789012:role/eo-logs</code>.</p>
     * @param string $CompressType <p>Data compression type. Valid values: <ul><li> gzip: gzip compression.</li></ul>If this parameter is not specified, compression is not enabled.</p>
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

        if (array_key_exists("BucketName",$param) and $param["BucketName"] !== null) {
            $this->BucketName = $param["BucketName"];
        }

        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("RoleARN",$param) and $param["RoleARN"] !== null) {
            $this->RoleARN = $param["RoleARN"];
        }

        if (array_key_exists("CompressType",$param) and $param["CompressType"] !== null) {
            $this->CompressType = $param["CompressType"];
        }
    }
}
