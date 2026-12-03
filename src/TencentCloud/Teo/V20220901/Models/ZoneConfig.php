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
 * Site acceleration configuration.
 *
 * @method SmartRoutingParameters getSmartRouting() Obtain <p>Intelligent acceleration configuration.</p>
 * @method void setSmartRouting(SmartRoutingParameters $SmartRouting) Set <p>Intelligent acceleration configuration.</p>
 * @method CacheConfigParameters getCache() Obtain <p>Cache expiration time configuration.</p>
 * @method void setCache(CacheConfigParameters $Cache) Set <p>Cache expiration time configuration.</p>
 * @method MaxAgeParameters getMaxAge() Obtain <p>Browser cache configuration.</p>
 * @method void setMaxAge(MaxAgeParameters $MaxAge) Set <p>Browser cache configuration.</p>
 * @method CacheKeyConfigParameters getCacheKey() Obtain <p>Node cache key configuration.</p>
 * @method void setCacheKey(CacheKeyConfigParameters $CacheKey) Set <p>Node cache key configuration.</p>
 * @method CachePrefreshParameters getCachePrefresh() Obtain <p>Cache prefresh configuration.</p>
 * @method void setCachePrefresh(CachePrefreshParameters $CachePrefresh) Set <p>Cache prefresh configuration.</p>
 * @method OfflineCacheParameters getOfflineCache() Obtain <p>Offline cache configuration.</p>
 * @method void setOfflineCache(OfflineCacheParameters $OfflineCache) Set <p>Offline cache configuration.</p>
 * @method CompressionParameters getCompression() Obtain <p>Intelligent compression configuration.</p>
 * @method void setCompression(CompressionParameters $Compression) Set <p>Intelligent compression configuration.</p>
 * @method ForceRedirectHTTPSParameters getForceRedirectHTTPS() Obtain <p>Forced HTTPS redirect configuration for access protocols.</p>
 * @method void setForceRedirectHTTPS(ForceRedirectHTTPSParameters $ForceRedirectHTTPS) Set <p>Forced HTTPS redirect configuration for access protocols.</p>
 * @method HSTSParameters getHSTS() Obtain <p>HSTS-related configuration.</p>
 * @method void setHSTS(HSTSParameters $HSTS) Set <p>HSTS-related configuration.</p>
 * @method TLSConfigParameters getTLSConfig() Obtain <p>TLS-related configuration.</p>
 * @method void setTLSConfig(TLSConfigParameters $TLSConfig) Set <p>TLS-related configuration.</p>
 * @method OCSPStaplingParameters getOCSPStapling() Obtain <p>OCSP stapling configuration.</p>
 * @method void setOCSPStapling(OCSPStaplingParameters $OCSPStapling) Set <p>OCSP stapling configuration.</p>
 * @method HTTP2Parameters getHTTP2() Obtain <p>HTTP/2-related configuration.</p>
 * @method void setHTTP2(HTTP2Parameters $HTTP2) Set <p>HTTP/2-related configuration.</p>
 * @method QUICParameters getQUIC() Obtain <p>QUIC access configuration.</p>
 * @method void setQUIC(QUICParameters $QUIC) Set <p>QUIC access configuration.</p>
 * @method UpstreamHTTP2Parameters getUpstreamHTTP2() Obtain <p>HTTP/2 origin-pull configuration.</p>
 * @method void setUpstreamHTTP2(UpstreamHTTP2Parameters $UpstreamHTTP2) Set <p>HTTP/2 origin-pull configuration.</p>
 * @method IPv6Parameters getIPv6() Obtain <p>IPv6 access configuration.</p>
 * @method void setIPv6(IPv6Parameters $IPv6) Set <p>IPv6 access configuration.</p>
 * @method WebSocketParameters getWebSocket() Obtain <p>WebSocket configuration.</p>
 * @method void setWebSocket(WebSocketParameters $WebSocket) Set <p>WebSocket configuration.</p>
 * @method PostMaxSizeParameters getPostMaxSize() Obtain <p>POST request transmission configuration.</p>
 * @method void setPostMaxSize(PostMaxSizeParameters $PostMaxSize) Set <p>POST request transmission configuration.</p>
 * @method ClientIPHeaderParameters getClientIPHeader() Obtain <p>Client IP origin-pull request header configuration.</p>
 * @method void setClientIPHeader(ClientIPHeaderParameters $ClientIPHeader) Set <p>Client IP origin-pull request header configuration.</p>
 * @method ClientIPCountryParameters getClientIPCountry() Obtain <p>Configuration of whether to include the region information of the client IP during origin-pull.</p>
 * @method void setClientIPCountry(ClientIPCountryParameters $ClientIPCountry) Set <p>Configuration of whether to include the region information of the client IP during origin-pull.</p>
 * @method GrpcParameters getGrpc() Obtain <p>gRPC protocol support configuration.</p>
 * @method void setGrpc(GrpcParameters $Grpc) Set <p>gRPC protocol support configuration.</p>
 * @method NetworkErrorLoggingParameters getNetworkErrorLogging() Obtain <p>Network error logging configuration.</p>
 * @method void setNetworkErrorLogging(NetworkErrorLoggingParameters $NetworkErrorLogging) Set <p>Network error logging configuration.</p>
 * @method AccelerateMainlandParameters getAccelerateMainland() Obtain <p>Acceleration optimization configuration for the Chinese mainland.</p>
 * @method void setAccelerateMainland(AccelerateMainlandParameters $AccelerateMainland) Set <p>Acceleration optimization configuration for the Chinese mainland.</p>
 * @method StandardDebugParameters getStandardDebug() Obtain <p>Standard Debug configuration.</p>
 * @method void setStandardDebug(StandardDebugParameters $StandardDebug) Set <p>Standard Debug configuration.</p>
 * @method URLNormalizationParameters getURLNormalization() Obtain <p>URL normalization configuration.</p>
 * @method void setURLNormalization(URLNormalizationParameters $URLNormalization) Set <p>URL normalization configuration.</p>
 */
class ZoneConfig extends AbstractModel
{
    /**
     * @var SmartRoutingParameters <p>Intelligent acceleration configuration.</p>
     */
    public $SmartRouting;

    /**
     * @var CacheConfigParameters <p>Cache expiration time configuration.</p>
     */
    public $Cache;

    /**
     * @var MaxAgeParameters <p>Browser cache configuration.</p>
     */
    public $MaxAge;

    /**
     * @var CacheKeyConfigParameters <p>Node cache key configuration.</p>
     */
    public $CacheKey;

    /**
     * @var CachePrefreshParameters <p>Cache prefresh configuration.</p>
     */
    public $CachePrefresh;

    /**
     * @var OfflineCacheParameters <p>Offline cache configuration.</p>
     */
    public $OfflineCache;

    /**
     * @var CompressionParameters <p>Intelligent compression configuration.</p>
     */
    public $Compression;

    /**
     * @var ForceRedirectHTTPSParameters <p>Forced HTTPS redirect configuration for access protocols.</p>
     */
    public $ForceRedirectHTTPS;

    /**
     * @var HSTSParameters <p>HSTS-related configuration.</p>
     */
    public $HSTS;

    /**
     * @var TLSConfigParameters <p>TLS-related configuration.</p>
     */
    public $TLSConfig;

    /**
     * @var OCSPStaplingParameters <p>OCSP stapling configuration.</p>
     */
    public $OCSPStapling;

    /**
     * @var HTTP2Parameters <p>HTTP/2-related configuration.</p>
     */
    public $HTTP2;

    /**
     * @var QUICParameters <p>QUIC access configuration.</p>
     */
    public $QUIC;

    /**
     * @var UpstreamHTTP2Parameters <p>HTTP/2 origin-pull configuration.</p>
     */
    public $UpstreamHTTP2;

    /**
     * @var IPv6Parameters <p>IPv6 access configuration.</p>
     */
    public $IPv6;

    /**
     * @var WebSocketParameters <p>WebSocket configuration.</p>
     */
    public $WebSocket;

    /**
     * @var PostMaxSizeParameters <p>POST request transmission configuration.</p>
     */
    public $PostMaxSize;

    /**
     * @var ClientIPHeaderParameters <p>Client IP origin-pull request header configuration.</p>
     */
    public $ClientIPHeader;

    /**
     * @var ClientIPCountryParameters <p>Configuration of whether to include the region information of the client IP during origin-pull.</p>
     */
    public $ClientIPCountry;

    /**
     * @var GrpcParameters <p>gRPC protocol support configuration.</p>
     */
    public $Grpc;

    /**
     * @var NetworkErrorLoggingParameters <p>Network error logging configuration.</p>
     */
    public $NetworkErrorLogging;

    /**
     * @var AccelerateMainlandParameters <p>Acceleration optimization configuration for the Chinese mainland.</p>
     */
    public $AccelerateMainland;

    /**
     * @var StandardDebugParameters <p>Standard Debug configuration.</p>
     */
    public $StandardDebug;

    /**
     * @var URLNormalizationParameters <p>URL normalization configuration.</p>
     */
    public $URLNormalization;

    /**
     * @param SmartRoutingParameters $SmartRouting <p>Intelligent acceleration configuration.</p>
     * @param CacheConfigParameters $Cache <p>Cache expiration time configuration.</p>
     * @param MaxAgeParameters $MaxAge <p>Browser cache configuration.</p>
     * @param CacheKeyConfigParameters $CacheKey <p>Node cache key configuration.</p>
     * @param CachePrefreshParameters $CachePrefresh <p>Cache prefresh configuration.</p>
     * @param OfflineCacheParameters $OfflineCache <p>Offline cache configuration.</p>
     * @param CompressionParameters $Compression <p>Intelligent compression configuration.</p>
     * @param ForceRedirectHTTPSParameters $ForceRedirectHTTPS <p>Forced HTTPS redirect configuration for access protocols.</p>
     * @param HSTSParameters $HSTS <p>HSTS-related configuration.</p>
     * @param TLSConfigParameters $TLSConfig <p>TLS-related configuration.</p>
     * @param OCSPStaplingParameters $OCSPStapling <p>OCSP stapling configuration.</p>
     * @param HTTP2Parameters $HTTP2 <p>HTTP/2-related configuration.</p>
     * @param QUICParameters $QUIC <p>QUIC access configuration.</p>
     * @param UpstreamHTTP2Parameters $UpstreamHTTP2 <p>HTTP/2 origin-pull configuration.</p>
     * @param IPv6Parameters $IPv6 <p>IPv6 access configuration.</p>
     * @param WebSocketParameters $WebSocket <p>WebSocket configuration.</p>
     * @param PostMaxSizeParameters $PostMaxSize <p>POST request transmission configuration.</p>
     * @param ClientIPHeaderParameters $ClientIPHeader <p>Client IP origin-pull request header configuration.</p>
     * @param ClientIPCountryParameters $ClientIPCountry <p>Configuration of whether to include the region information of the client IP during origin-pull.</p>
     * @param GrpcParameters $Grpc <p>gRPC protocol support configuration.</p>
     * @param NetworkErrorLoggingParameters $NetworkErrorLogging <p>Network error logging configuration.</p>
     * @param AccelerateMainlandParameters $AccelerateMainland <p>Acceleration optimization configuration for the Chinese mainland.</p>
     * @param StandardDebugParameters $StandardDebug <p>Standard Debug configuration.</p>
     * @param URLNormalizationParameters $URLNormalization <p>URL normalization configuration.</p>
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
        if (array_key_exists("SmartRouting",$param) and $param["SmartRouting"] !== null) {
            $this->SmartRouting = new SmartRoutingParameters();
            $this->SmartRouting->deserialize($param["SmartRouting"]);
        }

        if (array_key_exists("Cache",$param) and $param["Cache"] !== null) {
            $this->Cache = new CacheConfigParameters();
            $this->Cache->deserialize($param["Cache"]);
        }

        if (array_key_exists("MaxAge",$param) and $param["MaxAge"] !== null) {
            $this->MaxAge = new MaxAgeParameters();
            $this->MaxAge->deserialize($param["MaxAge"]);
        }

        if (array_key_exists("CacheKey",$param) and $param["CacheKey"] !== null) {
            $this->CacheKey = new CacheKeyConfigParameters();
            $this->CacheKey->deserialize($param["CacheKey"]);
        }

        if (array_key_exists("CachePrefresh",$param) and $param["CachePrefresh"] !== null) {
            $this->CachePrefresh = new CachePrefreshParameters();
            $this->CachePrefresh->deserialize($param["CachePrefresh"]);
        }

        if (array_key_exists("OfflineCache",$param) and $param["OfflineCache"] !== null) {
            $this->OfflineCache = new OfflineCacheParameters();
            $this->OfflineCache->deserialize($param["OfflineCache"]);
        }

        if (array_key_exists("Compression",$param) and $param["Compression"] !== null) {
            $this->Compression = new CompressionParameters();
            $this->Compression->deserialize($param["Compression"]);
        }

        if (array_key_exists("ForceRedirectHTTPS",$param) and $param["ForceRedirectHTTPS"] !== null) {
            $this->ForceRedirectHTTPS = new ForceRedirectHTTPSParameters();
            $this->ForceRedirectHTTPS->deserialize($param["ForceRedirectHTTPS"]);
        }

        if (array_key_exists("HSTS",$param) and $param["HSTS"] !== null) {
            $this->HSTS = new HSTSParameters();
            $this->HSTS->deserialize($param["HSTS"]);
        }

        if (array_key_exists("TLSConfig",$param) and $param["TLSConfig"] !== null) {
            $this->TLSConfig = new TLSConfigParameters();
            $this->TLSConfig->deserialize($param["TLSConfig"]);
        }

        if (array_key_exists("OCSPStapling",$param) and $param["OCSPStapling"] !== null) {
            $this->OCSPStapling = new OCSPStaplingParameters();
            $this->OCSPStapling->deserialize($param["OCSPStapling"]);
        }

        if (array_key_exists("HTTP2",$param) and $param["HTTP2"] !== null) {
            $this->HTTP2 = new HTTP2Parameters();
            $this->HTTP2->deserialize($param["HTTP2"]);
        }

        if (array_key_exists("QUIC",$param) and $param["QUIC"] !== null) {
            $this->QUIC = new QUICParameters();
            $this->QUIC->deserialize($param["QUIC"]);
        }

        if (array_key_exists("UpstreamHTTP2",$param) and $param["UpstreamHTTP2"] !== null) {
            $this->UpstreamHTTP2 = new UpstreamHTTP2Parameters();
            $this->UpstreamHTTP2->deserialize($param["UpstreamHTTP2"]);
        }

        if (array_key_exists("IPv6",$param) and $param["IPv6"] !== null) {
            $this->IPv6 = new IPv6Parameters();
            $this->IPv6->deserialize($param["IPv6"]);
        }

        if (array_key_exists("WebSocket",$param) and $param["WebSocket"] !== null) {
            $this->WebSocket = new WebSocketParameters();
            $this->WebSocket->deserialize($param["WebSocket"]);
        }

        if (array_key_exists("PostMaxSize",$param) and $param["PostMaxSize"] !== null) {
            $this->PostMaxSize = new PostMaxSizeParameters();
            $this->PostMaxSize->deserialize($param["PostMaxSize"]);
        }

        if (array_key_exists("ClientIPHeader",$param) and $param["ClientIPHeader"] !== null) {
            $this->ClientIPHeader = new ClientIPHeaderParameters();
            $this->ClientIPHeader->deserialize($param["ClientIPHeader"]);
        }

        if (array_key_exists("ClientIPCountry",$param) and $param["ClientIPCountry"] !== null) {
            $this->ClientIPCountry = new ClientIPCountryParameters();
            $this->ClientIPCountry->deserialize($param["ClientIPCountry"]);
        }

        if (array_key_exists("Grpc",$param) and $param["Grpc"] !== null) {
            $this->Grpc = new GrpcParameters();
            $this->Grpc->deserialize($param["Grpc"]);
        }

        if (array_key_exists("NetworkErrorLogging",$param) and $param["NetworkErrorLogging"] !== null) {
            $this->NetworkErrorLogging = new NetworkErrorLoggingParameters();
            $this->NetworkErrorLogging->deserialize($param["NetworkErrorLogging"]);
        }

        if (array_key_exists("AccelerateMainland",$param) and $param["AccelerateMainland"] !== null) {
            $this->AccelerateMainland = new AccelerateMainlandParameters();
            $this->AccelerateMainland->deserialize($param["AccelerateMainland"]);
        }

        if (array_key_exists("StandardDebug",$param) and $param["StandardDebug"] !== null) {
            $this->StandardDebug = new StandardDebugParameters();
            $this->StandardDebug->deserialize($param["StandardDebug"]);
        }

        if (array_key_exists("URLNormalization",$param) and $param["URLNormalization"] !== null) {
            $this->URLNormalization = new URLNormalizationParameters();
            $this->URLNormalization->deserialize($param["URLNormalization"]);
        }
    }
}
