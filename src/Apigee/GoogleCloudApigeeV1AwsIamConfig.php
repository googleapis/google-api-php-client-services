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

namespace Google\Service\Apigee;

class GoogleCloudApigeeV1AwsIamConfig extends \Google\Model
{
  /**
   * Not specified. Rejected.
   */
  public const AUTH_MODEL_AUTH_MODEL_UNSPECIFIED = 'AUTH_MODEL_UNSPECIFIED';
  /**
   * `AssumeRoleWithWebIdentity` with a Google-signed ID token.
   */
  public const AUTH_MODEL_WORKLOAD_IDENTITY_FEDERATION = 'WORKLOAD_IDENTITY_FEDERATION';
  /**
   * Optional. The Google ID token's `aud`. Defaults to `sts.amazonaws.com`.
   *
   * @var string
   */
  public $audience;
  /**
   * Required. How Apigee obtains AWS credentials.
   *
   * @var string
   */
  public $authModel;
  /**
   * Optional. Overrides the AuthProvider's `google_identity` for this step.
   *
   * @var string
   */
  public $gcpServiceAccount;
  /**
   * Required. AWS region, for example `us-east-1`.
   *
   * @var string
   */
  public $region;
  /**
   * Required. The IAM role to assume, for example
   * `arn:aws:iam::123456789012:role/ApigeeBedrockCallerRole`.
   *
   * @var string
   */
  public $roleArn;
  /**
   * Required. SigV4 service name, for example `bedrock` or `s3`.
   *
   * @var string
   */
  public $service;

  /**
   * Optional. The Google ID token's `aud`. Defaults to `sts.amazonaws.com`.
   *
   * @param string $audience
   */
  public function setAudience($audience)
  {
    $this->audience = $audience;
  }
  /**
   * @return string
   */
  public function getAudience()
  {
    return $this->audience;
  }
  /**
   * Required. How Apigee obtains AWS credentials.
   *
   * Accepted values: AUTH_MODEL_UNSPECIFIED, WORKLOAD_IDENTITY_FEDERATION
   *
   * @param self::AUTH_MODEL_* $authModel
   */
  public function setAuthModel($authModel)
  {
    $this->authModel = $authModel;
  }
  /**
   * @return self::AUTH_MODEL_*
   */
  public function getAuthModel()
  {
    return $this->authModel;
  }
  /**
   * Optional. Overrides the AuthProvider's `google_identity` for this step.
   *
   * @param string $gcpServiceAccount
   */
  public function setGcpServiceAccount($gcpServiceAccount)
  {
    $this->gcpServiceAccount = $gcpServiceAccount;
  }
  /**
   * @return string
   */
  public function getGcpServiceAccount()
  {
    return $this->gcpServiceAccount;
  }
  /**
   * Required. AWS region, for example `us-east-1`.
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
  /**
   * Required. The IAM role to assume, for example
   * `arn:aws:iam::123456789012:role/ApigeeBedrockCallerRole`.
   *
   * @param string $roleArn
   */
  public function setRoleArn($roleArn)
  {
    $this->roleArn = $roleArn;
  }
  /**
   * @return string
   */
  public function getRoleArn()
  {
    return $this->roleArn;
  }
  /**
   * Required. SigV4 service name, for example `bedrock` or `s3`.
   *
   * @param string $service
   */
  public function setService($service)
  {
    $this->service = $service;
  }
  /**
   * @return string
   */
  public function getService()
  {
    return $this->service;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApigeeV1AwsIamConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1AwsIamConfig');
