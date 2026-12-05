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

namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1BotVerificationInfo extends \Google\Model
{
  /**
   * Default value. The verification level is unspecified or unknown.
   */
  public const VERIFICATION_LEVEL_VERIFICATION_LEVEL_UNSPECIFIED = 'VERIFICATION_LEVEL_UNSPECIFIED';
  /**
   * Bot identity is suspected based on heuristic signals, but not verified by
   * reCAPTCHA. Suspected detections might evolve as bot signatures change.
   */
  public const VERIFICATION_LEVEL_SUSPECTED = 'SUSPECTED';
  /**
   * Bot has not declared its identity, but reCAPTCHA identified it with high
   * confidence based on technical signatures. Undeclared detections might
   * evolve as bot signatures change.
   */
  public const VERIFICATION_LEVEL_UNDECLARED = 'UNDECLARED';
  /**
   * Bot has self-identified, but its identity has not been verified by
   * reCAPTCHA.
   */
  public const VERIFICATION_LEVEL_SELF_IDENTIFIED = 'SELF_IDENTIFIED';
  /**
   * Bot identity has been verified by reCAPTCHA.
   */
  public const VERIFICATION_LEVEL_VERIFIED = 'VERIFIED';
  /**
   * Optional. The verification level indicating reCAPTCHA's confidence in the
   * bot's identity.
   *
   * @var string
   */
  public $verificationLevel;

  /**
   * Optional. The verification level indicating reCAPTCHA's confidence in the
   * bot's identity.
   *
   * Accepted values: VERIFICATION_LEVEL_UNSPECIFIED, SUSPECTED, UNDECLARED,
   * SELF_IDENTIFIED, VERIFIED
   *
   * @param self::VERIFICATION_LEVEL_* $verificationLevel
   */
  public function setVerificationLevel($verificationLevel)
  {
    $this->verificationLevel = $verificationLevel;
  }
  /**
   * @return self::VERIFICATION_LEVEL_*
   */
  public function getVerificationLevel()
  {
    return $this->verificationLevel;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudRecaptchaenterpriseV1BotVerificationInfo::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1BotVerificationInfo');
