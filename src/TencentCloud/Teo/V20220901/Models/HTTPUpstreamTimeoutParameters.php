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
 * Layer-7 origin-pull timeout configuration.
 *
 * @method integer getResponseTimeout() Obtain <p>HTTP response timeout.</p><p>Valid values: [5, 600]</p><p>Unit: seconds</p><p>Default value: 15</p><p>The node starts timing after sending the request to the origin server. If no data is returned by the origin server within the specified time, a timeout is determined. After the response starts to be received, if the interval between two consecutive data receptions exceeds the specified value, a timeout is also determined. When the node uploads the request body to the origin server, the interval between two consecutive data transmissions is also limited by this value. This value does not limit the total duration of the entire response. As long as the origin server keeps returning data, large file downloads will not be interrupted.<br>Note: This parameter is not returned in the output when it is not set.</p>
 * @method void setResponseTimeout(integer $ResponseTimeout) Set <p>HTTP response timeout.</p><p>Valid values: [5, 600]</p><p>Unit: seconds</p><p>Default value: 15</p><p>The node starts timing after sending the request to the origin server. If no data is returned by the origin server within the specified time, a timeout is determined. After the response starts to be received, if the interval between two consecutive data receptions exceeds the specified value, a timeout is also determined. When the node uploads the request body to the origin server, the interval between two consecutive data transmissions is also limited by this value. This value does not limit the total duration of the entire response. As long as the origin server keeps returning data, large file downloads will not be interrupted.<br>Note: This parameter is not returned in the output when it is not set.</p>
 * @method integer getTCPConnectTimeout() Obtain <p>Timeout for establishing a TCP connection to the origin server.</p><p>Valid values: [5, 120]</p><p>Unit: seconds</p><p>Default value: 5</p><p>After the node initiates a TCP connection to the origin server, if the origin server does not complete the response within the specified time, the connection establishment is determined to have timed out. This value only constrains the TCP connection establishment itself. The time to wait for the origin server response after the connection is established is controlled by ResponseTimeout.<br>Note: This parameter is not returned in the output when it is not set.</p>
 * @method void setTCPConnectTimeout(integer $TCPConnectTimeout) Set <p>Timeout for establishing a TCP connection to the origin server.</p><p>Valid values: [5, 120]</p><p>Unit: seconds</p><p>Default value: 5</p><p>After the node initiates a TCP connection to the origin server, if the origin server does not complete the response within the specified time, the connection establishment is determined to have timed out. This value only constrains the TCP connection establishment itself. The time to wait for the origin server response after the connection is established is controlled by ResponseTimeout.<br>Note: This parameter is not returned in the output when it is not set.</p>
 * @method integer getKeepaliveTimeout() Obtain <p>Idle timeout for persistent connections to the origin server.</p><p>Valid values: [5, 600]</p><p>Unit: seconds</p><p>After an origin-pull request is completed, the connection between the node and the origin server is returned to the connection pool and enters the idle state. If no new origin-pull request reuses this connection within the specified time, the node actively closes the connection. This parameter only applies to connections that directly connect to the origin server. Internal connections between EdgeOne nodes are not affected. This parameter only takes effect for HTTP/1.x connections. HTTP/2 and HTTP/3 (QUIC) connections are not affected. It is recommended that this value be smaller than the persistent connection timeout of the origin server (for example, the default keepalive_timeout of Nginx is 75 seconds). Otherwise, the node may reuse a connection that has been closed by the origin server, causing origin-pull failure or retries.<br>Note: This parameter is not returned in the output when it is not set.</p>
 * @method void setKeepaliveTimeout(integer $KeepaliveTimeout) Set <p>Idle timeout for persistent connections to the origin server.</p><p>Valid values: [5, 600]</p><p>Unit: seconds</p><p>After an origin-pull request is completed, the connection between the node and the origin server is returned to the connection pool and enters the idle state. If no new origin-pull request reuses this connection within the specified time, the node actively closes the connection. This parameter only applies to connections that directly connect to the origin server. Internal connections between EdgeOne nodes are not affected. This parameter only takes effect for HTTP/1.x connections. HTTP/2 and HTTP/3 (QUIC) connections are not affected. It is recommended that this value be smaller than the persistent connection timeout of the origin server (for example, the default keepalive_timeout of Nginx is 75 seconds). Otherwise, the node may reuse a connection that has been closed by the origin server, causing origin-pull failure or retries.<br>Note: This parameter is not returned in the output when it is not set.</p>
 */
class HTTPUpstreamTimeoutParameters extends AbstractModel
{
    /**
     * @var integer <p>HTTP response timeout.</p><p>Valid values: [5, 600]</p><p>Unit: seconds</p><p>Default value: 15</p><p>The node starts timing after sending the request to the origin server. If no data is returned by the origin server within the specified time, a timeout is determined. After the response starts to be received, if the interval between two consecutive data receptions exceeds the specified value, a timeout is also determined. When the node uploads the request body to the origin server, the interval between two consecutive data transmissions is also limited by this value. This value does not limit the total duration of the entire response. As long as the origin server keeps returning data, large file downloads will not be interrupted.<br>Note: This parameter is not returned in the output when it is not set.</p>
     */
    public $ResponseTimeout;

    /**
     * @var integer <p>Timeout for establishing a TCP connection to the origin server.</p><p>Valid values: [5, 120]</p><p>Unit: seconds</p><p>Default value: 5</p><p>After the node initiates a TCP connection to the origin server, if the origin server does not complete the response within the specified time, the connection establishment is determined to have timed out. This value only constrains the TCP connection establishment itself. The time to wait for the origin server response after the connection is established is controlled by ResponseTimeout.<br>Note: This parameter is not returned in the output when it is not set.</p>
     */
    public $TCPConnectTimeout;

    /**
     * @var integer <p>Idle timeout for persistent connections to the origin server.</p><p>Valid values: [5, 600]</p><p>Unit: seconds</p><p>After an origin-pull request is completed, the connection between the node and the origin server is returned to the connection pool and enters the idle state. If no new origin-pull request reuses this connection within the specified time, the node actively closes the connection. This parameter only applies to connections that directly connect to the origin server. Internal connections between EdgeOne nodes are not affected. This parameter only takes effect for HTTP/1.x connections. HTTP/2 and HTTP/3 (QUIC) connections are not affected. It is recommended that this value be smaller than the persistent connection timeout of the origin server (for example, the default keepalive_timeout of Nginx is 75 seconds). Otherwise, the node may reuse a connection that has been closed by the origin server, causing origin-pull failure or retries.<br>Note: This parameter is not returned in the output when it is not set.</p>
     */
    public $KeepaliveTimeout;

    /**
     * @param integer $ResponseTimeout <p>HTTP response timeout.</p><p>Valid values: [5, 600]</p><p>Unit: seconds</p><p>Default value: 15</p><p>The node starts timing after sending the request to the origin server. If no data is returned by the origin server within the specified time, a timeout is determined. After the response starts to be received, if the interval between two consecutive data receptions exceeds the specified value, a timeout is also determined. When the node uploads the request body to the origin server, the interval between two consecutive data transmissions is also limited by this value. This value does not limit the total duration of the entire response. As long as the origin server keeps returning data, large file downloads will not be interrupted.<br>Note: This parameter is not returned in the output when it is not set.</p>
     * @param integer $TCPConnectTimeout <p>Timeout for establishing a TCP connection to the origin server.</p><p>Valid values: [5, 120]</p><p>Unit: seconds</p><p>Default value: 5</p><p>After the node initiates a TCP connection to the origin server, if the origin server does not complete the response within the specified time, the connection establishment is determined to have timed out. This value only constrains the TCP connection establishment itself. The time to wait for the origin server response after the connection is established is controlled by ResponseTimeout.<br>Note: This parameter is not returned in the output when it is not set.</p>
     * @param integer $KeepaliveTimeout <p>Idle timeout for persistent connections to the origin server.</p><p>Valid values: [5, 600]</p><p>Unit: seconds</p><p>After an origin-pull request is completed, the connection between the node and the origin server is returned to the connection pool and enters the idle state. If no new origin-pull request reuses this connection within the specified time, the node actively closes the connection. This parameter only applies to connections that directly connect to the origin server. Internal connections between EdgeOne nodes are not affected. This parameter only takes effect for HTTP/1.x connections. HTTP/2 and HTTP/3 (QUIC) connections are not affected. It is recommended that this value be smaller than the persistent connection timeout of the origin server (for example, the default keepalive_timeout of Nginx is 75 seconds). Otherwise, the node may reuse a connection that has been closed by the origin server, causing origin-pull failure or retries.<br>Note: This parameter is not returned in the output when it is not set.</p>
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
        if (array_key_exists("ResponseTimeout",$param) and $param["ResponseTimeout"] !== null) {
            $this->ResponseTimeout = $param["ResponseTimeout"];
        }

        if (array_key_exists("TCPConnectTimeout",$param) and $param["TCPConnectTimeout"] !== null) {
            $this->TCPConnectTimeout = $param["TCPConnectTimeout"];
        }

        if (array_key_exists("KeepaliveTimeout",$param) and $param["KeepaliveTimeout"] !== null) {
            $this->KeepaliveTimeout = $param["KeepaliveTimeout"];
        }
    }
}
