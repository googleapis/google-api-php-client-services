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

class GoogleCloudRecaptchaenterpriseV1RiskAnalysis extends \Google\Collection
{
  /**
   * Default unspecified type.
   */
  public const CHALLENGE_CHALLENGE_UNSPECIFIED = 'CHALLENGE_UNSPECIFIED';
  /**
   * No challenge was presented for solving.
   */
  public const CHALLENGE_NOCAPTCHA = 'NOCAPTCHA';
  /**
   * A solution was submitted that was correct.
   */
  public const CHALLENGE_PASSED = 'PASSED';
  /**
   * A solution was submitted that was incorrect or otherwise deemed suspicious.
   */
  public const CHALLENGE_FAILED = 'FAILED';
  /**
   * Default unspecified type.
   */
  public const LAST_CHALLENGE_TYPE_CHALLENGE_TYPE_UNSPECIFIED = 'CHALLENGE_TYPE_UNSPECIFIED';
  /**
   * A visual challenge.
   */
  public const LAST_CHALLENGE_TYPE_CHALLENGE_TYPE_VISUAL = 'CHALLENGE_TYPE_VISUAL';
  /**
   * An audio challenge.
   */
  public const LAST_CHALLENGE_TYPE_CHALLENGE_TYPE_AUDIO = 'CHALLENGE_TYPE_AUDIO';
  /**
   * A challenge requiring mobile device verification, completed by scanning a
   * QR code on desktop or clicking a verification button directly on a mobile
   * device.
   */
  public const LAST_CHALLENGE_TYPE_CHALLENGE_TYPE_QR_CODE = 'CHALLENGE_TYPE_QR_CODE';
  protected $collection_key = 'verifiedBots';
  /**
   * Output only. Challenge information for Universal, `POLICY_BASED_CHALLENGE`
   * and `INVISIBLE` keys.
   *
   * @var string
   */
  public $challenge;
  protected $detectedBotsType = GoogleCloudRecaptchaenterpriseV1Bot::class;
  protected $detectedBotsDataType = 'array';
  /**
   * Output only. Additional reasons contributing to the risk analysis verdict.
   * These reasons are available to Enterprise tier projects only. Contact sales
   * for more information. The set of reasons is subject to change.
   *
   * @var string[]
   */
  public $extendedVerdictReasons;
  /**
   * Output only. Type of the last challenge presented to the user for
   * Universal, `POLICY_BASED_CHALLENGE` and `INVISIBLE` keys. The field is only
   * set when a challenge was presented to the user.
   *
   * @var string
   */
  public $lastChallengeType;
  /**
   * Output only. Reasons contributing to the risk analysis verdict.
   *
   * @var string[]
   */
  public $reasons;
  /**
   * Output only. Legitimate event score from 0.0 to 1.0. (1.0 means very likely
   * legitimate traffic while 0.0 means very likely non-legitimate traffic).
   *
   * @var float
   */
  public $score;
  protected $verifiedBotsType = GoogleCloudRecaptchaenterpriseV1Bot::class;
  protected $verifiedBotsDataType = 'array';

  /**
   * Output only. Challenge information for Universal, `POLICY_BASED_CHALLENGE`
   * and `INVISIBLE` keys.
   *
   * Accepted values: CHALLENGE_UNSPECIFIED, NOCAPTCHA, PASSED, FAILED
   *
   * @param self::CHALLENGE_* $challenge
   */
  public function setChallenge($challenge)
  {
    $this->challenge = $challenge;
  }
  /**
   * @return self::CHALLENGE_*
   */
  public function getChallenge()
  {
    return $this->challenge;
  }
  /**
   * Output only. Bots detected in the event, ordered from highest to lowest
   * trust and confidence in the bot's identity (`VERIFIED`, `SELF_IDENTIFIED`,
   * `UNDECLARED`, `SUSPECTED`). Empty when no bots are detected, and typically
   * contains at most one entry unless multiple bot signatures match the event.
   *
   * @param GoogleCloudRecaptchaenterpriseV1Bot[] $detectedBots
   */
  public function setDetectedBots($detectedBots)
  {
    $this->detectedBots = $detectedBots;
  }
  /**
   * @return GoogleCloudRecaptchaenterpriseV1Bot[]
   */
  public function getDetectedBots()
  {
    return $this->detectedBots;
  }
  /**
   * Output only. Additional reasons contributing to the risk analysis verdict.
   * These reasons are available to Enterprise tier projects only. Contact sales
   * for more information. The set of reasons is subject to change.
   *
   * @param string[] $extendedVerdictReasons
   */
  public function setExtendedVerdictReasons($extendedVerdictReasons)
  {
    $this->extendedVerdictReasons = $extendedVerdictReasons;
  }
  /**
   * @return string[]
   */
  public function getExtendedVerdictReasons()
  {
    return $this->extendedVerdictReasons;
  }
  /**
   * Output only. Type of the last challenge presented to the user for
   * Universal, `POLICY_BASED_CHALLENGE` and `INVISIBLE` keys. The field is only
   * set when a challenge was presented to the user.
   *
   * Accepted values: CHALLENGE_TYPE_UNSPECIFIED, CHALLENGE_TYPE_VISUAL,
   * CHALLENGE_TYPE_AUDIO, CHALLENGE_TYPE_QR_CODE
   *
   * @param self::LAST_CHALLENGE_TYPE_* $lastChallengeType
   */
  public function setLastChallengeType($lastChallengeType)
  {
    $this->lastChallengeType = $lastChallengeType;
  }
  /**
   * @return self::LAST_CHALLENGE_TYPE_*
   */
  public function getLastChallengeType()
  {
    return $this->lastChallengeType;
  }
  /**
   * Output only. Reasons contributing to the risk analysis verdict.
   *
   * @param string[] $reasons
   */
  public function setReasons($reasons)
  {
    $this->reasons = $reasons;
  }
  /**
   * @return string[]
   */
  public function getReasons()
  {
    return $this->reasons;
  }
  /**
   * Output only. Legitimate event score from 0.0 to 1.0. (1.0 means very likely
   * legitimate traffic while 0.0 means very likely non-legitimate traffic).
   *
   * @param float $score
   */
  public function setScore($score)
  {
    $this->score = $score;
  }
  /**
   * @return float
   */
  public function getScore()
  {
    return $this->score;
  }
  /**
   * Output only. Bots with identities that have been verified by reCAPTCHA and
   * detected in the event.
   *
   * @param GoogleCloudRecaptchaenterpriseV1Bot[] $verifiedBots
   */
  public function setVerifiedBots($verifiedBots)
  {
    $this->verifiedBots = $verifiedBots;
  }
  /**
   * @return GoogleCloudRecaptchaenterpriseV1Bot[]
   */
  public function getVerifiedBots()
  {
    return $this->verifiedBots;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudRecaptchaenterpriseV1RiskAnalysis::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1RiskAnalysis');
