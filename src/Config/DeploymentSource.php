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

namespace Google\Service\Config;

class DeploymentSource extends \Google\Model
{
  /**
   * Required. The resource name of the source Deployment to import the output
   * from. Format:
   * projects/{project}/locations/{location}/deployments/{deployment} The source
   * deployment must be in the same project and location. A request that sets or
   * applies this reference requires the `config.deployments.get` and
   * `config.revisions.get` IAM permissions on the source deployment.
   *
   * @var string
   */
  public $deployment;
  /**
   * Required. The name of the output variable in the source deployment's latest
   * successfully applied revision.
   *
   * @var string
   */
  public $outputName;

  /**
   * Required. The resource name of the source Deployment to import the output
   * from. Format:
   * projects/{project}/locations/{location}/deployments/{deployment} The source
   * deployment must be in the same project and location. A request that sets or
   * applies this reference requires the `config.deployments.get` and
   * `config.revisions.get` IAM permissions on the source deployment.
   *
   * @param string $deployment
   */
  public function setDeployment($deployment)
  {
    $this->deployment = $deployment;
  }
  /**
   * @return string
   */
  public function getDeployment()
  {
    return $this->deployment;
  }
  /**
   * Required. The name of the output variable in the source deployment's latest
   * successfully applied revision.
   *
   * @param string $outputName
   */
  public function setOutputName($outputName)
  {
    $this->outputName = $outputName;
  }
  /**
   * @return string
   */
  public function getOutputName()
  {
    return $this->outputName;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(DeploymentSource::class, 'Google_Service_Config_DeploymentSource');
