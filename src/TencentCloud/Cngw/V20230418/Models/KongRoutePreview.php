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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Cloud-native gateway route information.
 *
 * @method string getID() Obtain <p>Service ID.</p>
 * @method void setID(string $ID) Set <p>Service ID.</p>
 * @method string getName() Obtain <p>Service name.</p>
 * @method void setName(string $Name) Set <p>Service name.</p>
 * @method array getMethods() Obtain <p>List of request methods.</p>
 * @method void setMethods(array $Methods) Set <p>List of request methods.</p>
 * @method array getPaths() Obtain <p>List of route Paths.</p>
 * @method void setPaths(array $Paths) Set <p>List of route Paths.</p>
 * @method array getHosts() Obtain <p>List of route Hosts.</p>
 * @method void setHosts(array $Hosts) Set <p>List of route Hosts.</p>
 * @method array getProtocols() Obtain <p>Protocol list.</p>
 * @method void setProtocols(array $Protocols) Set <p>Protocol list.</p>
 * @method boolean getPreserveHost() Obtain <p>Whether to retain the Host header.</p>
 * @method void setPreserveHost(boolean $PreserveHost) Set <p>Whether to retain the Host header.</p>
 * @method integer getHttpsRedirectStatusCode() Obtain <p>HTTPS redirect status code.</p>
 * @method void setHttpsRedirectStatusCode(integer $HttpsRedirectStatusCode) Set <p>HTTPS redirect status code.</p>
 * @method boolean getStripPath() Obtain <p>Whether to remove the path prefix.</p>
 * @method void setStripPath(boolean $StripPath) Set <p>Whether to remove the path prefix.</p>
 * @method string getCreatedTime() Obtain <p>Creation time.</p>
 * @method void setCreatedTime(string $CreatedTime) Set <p>Creation time.</p>
 * @method boolean getForceHttps() Obtain <p>Force https redirect.</p>
 * @method void setForceHttps(boolean $ForceHttps) Set <p>Force https redirect.</p>
 * @method string getServiceName() Obtain <p>Service name.</p>
 * @method void setServiceName(string $ServiceName) Set <p>Service name.</p>
 * @method string getServiceID() Obtain <p>Service ID.</p>
 * @method void setServiceID(string $ServiceID) Set <p>Service ID.</p>
 * @method array getDestinationPorts() Obtain <p>Destination port.</p>
 * @method void setDestinationPorts(array $DestinationPorts) Set <p>Destination port.</p>
 * @method array getHeaders() Obtain <p>headers</p>
 * @method void setHeaders(array $Headers) Set <p>headers</p>
 * @method boolean getRequestBuffering() Obtain <p>Whether to cache the request body. Default value: true.</p>
 * @method void setRequestBuffering(boolean $RequestBuffering) Set <p>Whether to cache the request body. Default value: true.</p>
 * @method boolean getResponseBuffering() Obtain <p>Whether to cache the response body. Default value: true.</p>
 * @method void setResponseBuffering(boolean $ResponseBuffering) Set <p>Whether to cache the response body. Default value: true.</p>
 * @method integer getRegexPriority() Obtain <p>Regular expression priority.</p>
 * @method void setRegexPriority(integer $RegexPriority) Set <p>Regular expression priority.</p>
 * @method array getQueryStringParameters() Obtain <p>Query string parameter.</p>
 * @method void setQueryStringParameters(array $QueryStringParameters) Set <p>Query string parameter.</p>
 * @method string getRouteSource() Obtain <p>Route source.</p>
 * @method void setRouteSource(string $RouteSource) Set <p>Route source.</p>
 * @method array getTags() Obtain <p>Business tags bound to the user (route/service tag grouping capability, excluding Kong internal tags). If no tags are bound, this field is an empty array or is not returned. Associated requirement: Route/service tag grouping management.</p>
 * @method void setTags(array $Tags) Set <p>Business tags bound to the user (route/service tag grouping capability, excluding Kong internal tags). If no tags are bound, this field is an empty array or is not returned. Associated requirement: Route/service tag grouping management.</p>
 * @method integer getTimeout() Obtain <p>Timeout period, in milliseconds.</p>
 * @method void setTimeout(integer $Timeout) Set <p>Timeout period, in milliseconds.</p>
 * @method string getTimeoutSource() Obtain <p>Source of the route timeout configuration.</p>
 * @method void setTimeoutSource(string $TimeoutSource) Set <p>Source of the route timeout configuration.</p>
 */
class KongRoutePreview extends AbstractModel
{
    /**
     * @var string <p>Service ID.</p>
     */
    public $ID;

    /**
     * @var string <p>Service name.</p>
     */
    public $Name;

    /**
     * @var array <p>List of request methods.</p>
     */
    public $Methods;

    /**
     * @var array <p>List of route Paths.</p>
     */
    public $Paths;

    /**
     * @var array <p>List of route Hosts.</p>
     */
    public $Hosts;

    /**
     * @var array <p>Protocol list.</p>
     */
    public $Protocols;

    /**
     * @var boolean <p>Whether to retain the Host header.</p>
     */
    public $PreserveHost;

    /**
     * @var integer <p>HTTPS redirect status code.</p>
     */
    public $HttpsRedirectStatusCode;

    /**
     * @var boolean <p>Whether to remove the path prefix.</p>
     */
    public $StripPath;

    /**
     * @var string <p>Creation time.</p>
     */
    public $CreatedTime;

    /**
     * @var boolean <p>Force https redirect.</p>
     * @deprecated
     */
    public $ForceHttps;

    /**
     * @var string <p>Service name.</p>
     */
    public $ServiceName;

    /**
     * @var string <p>Service ID.</p>
     */
    public $ServiceID;

    /**
     * @var array <p>Destination port.</p>
     */
    public $DestinationPorts;

    /**
     * @var array <p>headers</p>
     */
    public $Headers;

    /**
     * @var boolean <p>Whether to cache the request body. Default value: true.</p>
     */
    public $RequestBuffering;

    /**
     * @var boolean <p>Whether to cache the response body. Default value: true.</p>
     */
    public $ResponseBuffering;

    /**
     * @var integer <p>Regular expression priority.</p>
     */
    public $RegexPriority;

    /**
     * @var array <p>Query string parameter.</p>
     */
    public $QueryStringParameters;

    /**
     * @var string <p>Route source.</p>
     */
    public $RouteSource;

    /**
     * @var array <p>Business tags bound to the user (route/service tag grouping capability, excluding Kong internal tags). If no tags are bound, this field is an empty array or is not returned. Associated requirement: Route/service tag grouping management.</p>
     */
    public $Tags;

    /**
     * @var integer <p>Timeout period, in milliseconds.</p>
     */
    public $Timeout;

    /**
     * @var string <p>Source of the route timeout configuration.</p>
     */
    public $TimeoutSource;

    /**
     * @param string $ID <p>Service ID.</p>
     * @param string $Name <p>Service name.</p>
     * @param array $Methods <p>List of request methods.</p>
     * @param array $Paths <p>List of route Paths.</p>
     * @param array $Hosts <p>List of route Hosts.</p>
     * @param array $Protocols <p>Protocol list.</p>
     * @param boolean $PreserveHost <p>Whether to retain the Host header.</p>
     * @param integer $HttpsRedirectStatusCode <p>HTTPS redirect status code.</p>
     * @param boolean $StripPath <p>Whether to remove the path prefix.</p>
     * @param string $CreatedTime <p>Creation time.</p>
     * @param boolean $ForceHttps <p>Force https redirect.</p>
     * @param string $ServiceName <p>Service name.</p>
     * @param string $ServiceID <p>Service ID.</p>
     * @param array $DestinationPorts <p>Destination port.</p>
     * @param array $Headers <p>headers</p>
     * @param boolean $RequestBuffering <p>Whether to cache the request body. Default value: true.</p>
     * @param boolean $ResponseBuffering <p>Whether to cache the response body. Default value: true.</p>
     * @param integer $RegexPriority <p>Regular expression priority.</p>
     * @param array $QueryStringParameters <p>Query string parameter.</p>
     * @param string $RouteSource <p>Route source.</p>
     * @param array $Tags <p>Business tags bound to the user (route/service tag grouping capability, excluding Kong internal tags). If no tags are bound, this field is an empty array or is not returned. Associated requirement: Route/service tag grouping management.</p>
     * @param integer $Timeout <p>Timeout period, in milliseconds.</p>
     * @param string $TimeoutSource <p>Source of the route timeout configuration.</p>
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
        if (array_key_exists("ID",$param) and $param["ID"] !== null) {
            $this->ID = $param["ID"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Methods",$param) and $param["Methods"] !== null) {
            $this->Methods = $param["Methods"];
        }

        if (array_key_exists("Paths",$param) and $param["Paths"] !== null) {
            $this->Paths = $param["Paths"];
        }

        if (array_key_exists("Hosts",$param) and $param["Hosts"] !== null) {
            $this->Hosts = $param["Hosts"];
        }

        if (array_key_exists("Protocols",$param) and $param["Protocols"] !== null) {
            $this->Protocols = $param["Protocols"];
        }

        if (array_key_exists("PreserveHost",$param) and $param["PreserveHost"] !== null) {
            $this->PreserveHost = $param["PreserveHost"];
        }

        if (array_key_exists("HttpsRedirectStatusCode",$param) and $param["HttpsRedirectStatusCode"] !== null) {
            $this->HttpsRedirectStatusCode = $param["HttpsRedirectStatusCode"];
        }

        if (array_key_exists("StripPath",$param) and $param["StripPath"] !== null) {
            $this->StripPath = $param["StripPath"];
        }

        if (array_key_exists("CreatedTime",$param) and $param["CreatedTime"] !== null) {
            $this->CreatedTime = $param["CreatedTime"];
        }

        if (array_key_exists("ForceHttps",$param) and $param["ForceHttps"] !== null) {
            $this->ForceHttps = $param["ForceHttps"];
        }

        if (array_key_exists("ServiceName",$param) and $param["ServiceName"] !== null) {
            $this->ServiceName = $param["ServiceName"];
        }

        if (array_key_exists("ServiceID",$param) and $param["ServiceID"] !== null) {
            $this->ServiceID = $param["ServiceID"];
        }

        if (array_key_exists("DestinationPorts",$param) and $param["DestinationPorts"] !== null) {
            $this->DestinationPorts = $param["DestinationPorts"];
        }

        if (array_key_exists("Headers",$param) and $param["Headers"] !== null) {
            $this->Headers = [];
            foreach ($param["Headers"] as $key => $value){
                $obj = new KVMapping();
                $obj->deserialize($value);
                array_push($this->Headers, $obj);
            }
        }

        if (array_key_exists("RequestBuffering",$param) and $param["RequestBuffering"] !== null) {
            $this->RequestBuffering = $param["RequestBuffering"];
        }

        if (array_key_exists("ResponseBuffering",$param) and $param["ResponseBuffering"] !== null) {
            $this->ResponseBuffering = $param["ResponseBuffering"];
        }

        if (array_key_exists("RegexPriority",$param) and $param["RegexPriority"] !== null) {
            $this->RegexPriority = $param["RegexPriority"];
        }

        if (array_key_exists("QueryStringParameters",$param) and $param["QueryStringParameters"] !== null) {
            $this->QueryStringParameters = [];
            foreach ($param["QueryStringParameters"] as $key => $value){
                $obj = new KVMapping();
                $obj->deserialize($value);
                array_push($this->QueryStringParameters, $obj);
            }
        }

        if (array_key_exists("RouteSource",$param) and $param["RouteSource"] !== null) {
            $this->RouteSource = $param["RouteSource"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new KongUserTagKV();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("Timeout",$param) and $param["Timeout"] !== null) {
            $this->Timeout = $param["Timeout"];
        }

        if (array_key_exists("TimeoutSource",$param) and $param["TimeoutSource"] !== null) {
            $this->TimeoutSource = $param["TimeoutSource"];
        }
    }
}
