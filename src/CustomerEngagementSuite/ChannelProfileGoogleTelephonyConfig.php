<?php
/*
 * Copyright 2014 Google Inc.
 *
 * Licensed under the Apache License, Version 2.0 (the "License"); you may not
 * use this file except in compliance with the License. You may obtain a copy of
 * the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS, WITHOUT
 * WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the
 * License for the specific language governing permissions and limitations under
 * the License.
 */

namespace Google\Service\CustomerEngagementSuite;

class ChannelProfileGoogleTelephonyConfig extends \Google\Model
{
  /**
   * Unspecified phone number type.
   */
  public const PHONE_NUMBER_TYPE_PHONE_NUMBER_TYPE_UNSPECIFIED = 'PHONE_NUMBER_TYPE_UNSPECIFIED';
  /**
   * Public Switched Telephone Network (PSTN) phone number.
   */
  public const PHONE_NUMBER_TYPE_PSTN = 'PSTN';
  /**
   * Virtual phone number.
   */
  public const PHONE_NUMBER_TYPE_VIRTUAL = 'VIRTUAL';
  /**
   * Optional. The ITU country calling code for PSTN phone numbers (e.g. `1` for
   * US). Defaults to `1` if unset.
   *
   * @var int
   */
  public $countryCode;
  protected $phoneNumberDataType = '';
  /**
   * Required. The type of phone number to provision.
   *
   * @var string
   */
  public $phoneNumberType;
  /**
   * Optional. The GCP region to provision the telephony resources in (e.g.
   * `europe-west1`). Defaults to the deployment's location if unset.
   *
   * @var string
   */
  public $region;

  /**
   * Optional. The ITU country calling code for PSTN phone numbers (e.g. `1` for
   * US). Defaults to `1` if unset.
   *
   * @param int $countryCode
   */
  public function setCountryCode($countryCode)
  {
    $this->countryCode = $countryCode;
  }
  /**
   * @return int
   */
  public function getCountryCode()
  {
    return $this->countryCode;
  }
  /**
   * Output only. The provisioned Dialogflow phone number details.
   *
   * @param ChannelProfileGoogleTelephonyConfigPhoneNumber $phoneNumber
   */
  public function setPhoneNumber(ChannelProfileGoogleTelephonyConfigPhoneNumber $phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  /**
   * @return ChannelProfileGoogleTelephonyConfigPhoneNumber
   */
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  /**
   * Required. The type of phone number to provision.
   *
   * Accepted values: PHONE_NUMBER_TYPE_UNSPECIFIED, PSTN, VIRTUAL
   *
   * @param self::PHONE_NUMBER_TYPE_* $phoneNumberType
   */
  public function setPhoneNumberType($phoneNumberType)
  {
    $this->phoneNumberType = $phoneNumberType;
  }
  /**
   * @return self::PHONE_NUMBER_TYPE_*
   */
  public function getPhoneNumberType()
  {
    return $this->phoneNumberType;
  }
  /**
   * Optional. The GCP region to provision the telephony resources in (e.g.
   * `europe-west1`). Defaults to the deployment's location if unset.
   *
   * @param string $region
   */
  public function setRegion($region)
  {
    $this->region = $region;
  }
  /**
   * @return string
   */
  public function getRegion()
  {
    return $this->region;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ChannelProfileGoogleTelephonyConfig::class, 'Google_Service_CustomerEngagementSuite_ChannelProfileGoogleTelephonyConfig');
