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

namespace Google\Service\APIhub;

class GoogleCloudApihubV1A2AAgentSkill extends \Google\Collection
{
  protected $collection_key = 'tags';
  /**
   * Required. A detailed description of what the skill does.
   *
   * @var string
   */
  public $description;
  /**
   * Optional. Example prompts or scenarios the skill can handle.
   *
   * @var string[]
   */
  public $examples;
  /**
   * Required. A unique identifier for the skill within the agent card.
   *
   * @var string
   */
  public $id;
  /**
   * Optional. Supported input media types for this skill.
   *
   * @var string[]
   */
  public $inputModes;
  /**
   * Required. A human-readable name for the skill.
   *
   * @var string
   */
  public $name;
  /**
   * Optional. Supported output media types for this skill.
   *
   * @var string[]
   */
  public $outputModes;
  protected $securityRequirementsType = GoogleCloudApihubV1A2ASecurityRequirement::class;
  protected $securityRequirementsDataType = 'array';
  /**
   * Required. Keywords describing the skill's capabilities.
   *
   * @var string[]
   */
  public $tags;

  /**
   * Required. A detailed description of what the skill does.
   *
   * @param string $description
   */
  public function setDescription($description)
  {
    $this->description = $description;
  }
  /**
   * @return string
   */
  public function getDescription()
  {
    return $this->description;
  }
  /**
   * Optional. Example prompts or scenarios the skill can handle.
   *
   * @param string[] $examples
   */
  public function setExamples($examples)
  {
    $this->examples = $examples;
  }
  /**
   * @return string[]
   */
  public function getExamples()
  {
    return $this->examples;
  }
  /**
   * Required. A unique identifier for the skill within the agent card.
   *
   * @param string $id
   */
  public function setId($id)
  {
    $this->id = $id;
  }
  /**
   * @return string
   */
  public function getId()
  {
    return $this->id;
  }
  /**
   * Optional. Supported input media types for this skill.
   *
   * @param string[] $inputModes
   */
  public function setInputModes($inputModes)
  {
    $this->inputModes = $inputModes;
  }
  /**
   * @return string[]
   */
  public function getInputModes()
  {
    return $this->inputModes;
  }
  /**
   * Required. A human-readable name for the skill.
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
   * Optional. Supported output media types for this skill.
   *
   * @param string[] $outputModes
   */
  public function setOutputModes($outputModes)
  {
    $this->outputModes = $outputModes;
  }
  /**
   * @return string[]
   */
  public function getOutputModes()
  {
    return $this->outputModes;
  }
  /**
   * Optional. Security schemes required to invoke this skill.
   *
   * @param GoogleCloudApihubV1A2ASecurityRequirement[] $securityRequirements
   */
  public function setSecurityRequirements($securityRequirements)
  {
    $this->securityRequirements = $securityRequirements;
  }
  /**
   * @return GoogleCloudApihubV1A2ASecurityRequirement[]
   */
  public function getSecurityRequirements()
  {
    return $this->securityRequirements;
  }
  /**
   * Required. Keywords describing the skill's capabilities.
   *
   * @param string[] $tags
   */
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  /**
   * @return string[]
   */
  public function getTags()
  {
    return $this->tags;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApihubV1A2AAgentSkill::class, 'Google_Service_APIhub_GoogleCloudApihubV1A2AAgentSkill');
