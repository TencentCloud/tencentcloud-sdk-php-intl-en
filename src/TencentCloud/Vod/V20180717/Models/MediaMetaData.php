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
namespace TencentCloud\Vod\V20180717\Models;
use TencentCloud\Common\AbstractModel;

/**
 * VOD media file metadata
 *
 * @method integer getSize() Obtain Size of the uploaded media file (for HLS videos, the size is the sum of the m3u8 and ts file sizes), in bytes.
 * @method void setSize(integer $Size) Set Size of the uploaded media file (for HLS videos, the size is the sum of the m3u8 and ts file sizes), in bytes.
 * @method string getContainer() Obtain Container type, such as m4a and mp4.
 * @method void setContainer(string $Container) Set Container type, such as m4a and mp4.
 * @method integer getBitrate() Obtain Sum of the average video bitrate and average audio bitrate, in bps.
 * @method void setBitrate(integer $Bitrate) Set Sum of the average video bitrate and average audio bitrate, in bps.
 * @method integer getHeight() Obtain Maximum video height, in px.
 * @method void setHeight(integer $Height) Set Maximum video height, in px.
 * @method integer getWidth() Obtain Maximum video width, in px.
 * @method void setWidth(integer $Width) Set Maximum video width, in px.
 * @method float getDuration() Obtain Video duration, in seconds.
 * @method void setDuration(float $Duration) Set Video duration, in seconds.
 * @method integer getRotate() Obtain Angle selected when shooting the video, in degrees.
 * @method void setRotate(integer $Rotate) Set Angle selected when shooting the video, in degrees.
 * @method array getVideoStreamSet() Obtain Video stream information.
 * @method void setVideoStreamSet(array $VideoStreamSet) Set Video stream information.
 * @method array getAudioStreamSet() Obtain Audio stream information.
 * @method void setAudioStreamSet(array $AudioStreamSet) Set Audio stream information.
 * @method float getVideoDuration() Obtain Video duration, in seconds.
 * @method void setVideoDuration(float $VideoDuration) Set Video duration, in seconds.
 * @method float getAudioDuration() Obtain Audio duration, in seconds.
 * @method void setAudioDuration(float $AudioDuration) Set Audio duration, in seconds.
 * @method string getMd5() Obtain Md5 value of the media file.
<li><font color=red>Note</font>: To get the Md5 value of a media file, call the DescribeFileAttributes API after the task is completed.</li>
 * @method void setMd5(string $Md5) Set Md5 value of the media file.
<li><font color=red>Note</font>: To get the Md5 value of a media file, call the DescribeFileAttributes API after the task is completed.</li>
 */
class MediaMetaData extends AbstractModel
{
    /**
     * @var integer Size of the uploaded media file (for HLS videos, the size is the sum of the m3u8 and ts file sizes), in bytes.
     */
    public $Size;

    /**
     * @var string Container type, such as m4a and mp4.
     */
    public $Container;

    /**
     * @var integer Sum of the average video bitrate and average audio bitrate, in bps.
     */
    public $Bitrate;

    /**
     * @var integer Maximum video height, in px.
     */
    public $Height;

    /**
     * @var integer Maximum video width, in px.
     */
    public $Width;

    /**
     * @var float Video duration, in seconds.
     */
    public $Duration;

    /**
     * @var integer Angle selected when shooting the video, in degrees.
     */
    public $Rotate;

    /**
     * @var array Video stream information.
     */
    public $VideoStreamSet;

    /**
     * @var array Audio stream information.
     */
    public $AudioStreamSet;

    /**
     * @var float Video duration, in seconds.
     */
    public $VideoDuration;

    /**
     * @var float Audio duration, in seconds.
     */
    public $AudioDuration;

    /**
     * @var string Md5 value of the media file.
<li><font color=red>Note</font>: To get the Md5 value of a media file, call the DescribeFileAttributes API after the task is completed.</li>
     */
    public $Md5;

    /**
     * @param integer $Size Size of the uploaded media file (for HLS videos, the size is the sum of the m3u8 and ts file sizes), in bytes.
     * @param string $Container Container type, such as m4a and mp4.
     * @param integer $Bitrate Sum of the average video bitrate and average audio bitrate, in bps.
     * @param integer $Height Maximum video height, in px.
     * @param integer $Width Maximum video width, in px.
     * @param float $Duration Video duration, in seconds.
     * @param integer $Rotate Angle selected when shooting the video, in degrees.
     * @param array $VideoStreamSet Video stream information.
     * @param array $AudioStreamSet Audio stream information.
     * @param float $VideoDuration Video duration, in seconds.
     * @param float $AudioDuration Audio duration, in seconds.
     * @param string $Md5 Md5 value of the media file.
<li><font color=red>Note</font>: To get the Md5 value of a media file, call the DescribeFileAttributes API after the task is completed.</li>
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
        if (array_key_exists("Size",$param) and $param["Size"] !== null) {
            $this->Size = $param["Size"];
        }

        if (array_key_exists("Container",$param) and $param["Container"] !== null) {
            $this->Container = $param["Container"];
        }

        if (array_key_exists("Bitrate",$param) and $param["Bitrate"] !== null) {
            $this->Bitrate = $param["Bitrate"];
        }

        if (array_key_exists("Height",$param) and $param["Height"] !== null) {
            $this->Height = $param["Height"];
        }

        if (array_key_exists("Width",$param) and $param["Width"] !== null) {
            $this->Width = $param["Width"];
        }

        if (array_key_exists("Duration",$param) and $param["Duration"] !== null) {
            $this->Duration = $param["Duration"];
        }

        if (array_key_exists("Rotate",$param) and $param["Rotate"] !== null) {
            $this->Rotate = $param["Rotate"];
        }

        if (array_key_exists("VideoStreamSet",$param) and $param["VideoStreamSet"] !== null) {
            $this->VideoStreamSet = [];
            foreach ($param["VideoStreamSet"] as $key => $value){
                $obj = new MediaVideoStreamItem();
                $obj->deserialize($value);
                array_push($this->VideoStreamSet, $obj);
            }
        }

        if (array_key_exists("AudioStreamSet",$param) and $param["AudioStreamSet"] !== null) {
            $this->AudioStreamSet = [];
            foreach ($param["AudioStreamSet"] as $key => $value){
                $obj = new MediaAudioStreamItem();
                $obj->deserialize($value);
                array_push($this->AudioStreamSet, $obj);
            }
        }

        if (array_key_exists("VideoDuration",$param) and $param["VideoDuration"] !== null) {
            $this->VideoDuration = $param["VideoDuration"];
        }

        if (array_key_exists("AudioDuration",$param) and $param["AudioDuration"] !== null) {
            $this->AudioDuration = $param["AudioDuration"];
        }

        if (array_key_exists("Md5",$param) and $param["Md5"] !== null) {
            $this->Md5 = $param["Md5"];
        }
    }
}
