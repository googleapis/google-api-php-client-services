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

class ChannelProfileGoogleTelephonyConfigPhoneNumber extends \Google\Model
{
  /**
   * Output only. The Dialogflow ConversationProfile resource name linked to the
   * provisioned phone number. Format: `projects/{project}/locations/{location}/
   * conversationProfiles/{conversation_profile}`.
   *
   * @var string
   */
  public $conversationProfile;
  /**
   * Output only. The Dialogflow PhoneNumber resource name. Format:
   * `projects/{project}/locations/{location}/phoneNumbers/{phone_number}`.
   *
   * @var string
   */
  public $name;
  /**
   * Output only. The provisioned phone number in E.164 format.
   *
   * @var string
   */
  public $phoneNumber;

  /**
   * Output only. The Dialogflow ConversationProfile resource name linked to the
   * provisioned phone number. Format: `projects/{project}/locations/{location}/
   * conversationProfiles/{conversation_profile}`.
   *
   * @param string $conversationProfile
   */
  public function setConversationProfile($conversationProfile)
  {
    $this->conversationProfile = $conversationProfile;
  }
  /**
   * @return string
   */
  public function getConversationProfile()
  {
    return $this->conversationProfile;
  }
  /**
   * Output only. The Dialogflow PhoneNumber resource name. Format:
   * `projects/{project}/locations/{location}/phoneNumbers/{phone_number}`.
   *
   * @param string $name
   */
  public function setName($name)
  {
    $this->name = $name;
  }
  /**
   * @return string
   */
  public function getName()
  {
    return $this->name;
  }
  /**
   * Output only. The provisioned phone number in E.164 format.
   *
   * @param string $phoneNumber
   */
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  /**
   * @return string
   */
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ChannelProfileGoogleTelephonyConfigPhoneNumber::class, 'Google_Service_CustomerEngagementSuite_ChannelProfileGoogleTelephonyConfigPhoneNumber');
