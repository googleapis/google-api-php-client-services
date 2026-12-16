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

namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CustomDetectorConfigFilterField extends \Google\Model
{
  /**
   * Unspecified field type.
   */
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  /**
   * The text of a user prompt in the session.
   */
  public const TYPE_USER_PROMPT_TEXT = 'USER_PROMPT_TEXT';
  /**
   * The length in characters of a user prompt in the session.
   */
  public const TYPE_USER_PROMPT_LENGTH_CHARS = 'USER_PROMPT_LENGTH_CHARS';
  /**
   * The number of user-prompt turns in the session.
   */
  public const TYPE_USER_PROMPT_TURN_COUNT = 'USER_PROMPT_TURN_COUNT';
  /**
   * The text of a final model response in the session.
   */
  public const TYPE_LLM_RESPONSE_TEXT = 'LLM_RESPONSE_TEXT';
  /**
   * The length in characters of a final model response in the session.
   */
  public const TYPE_LLM_RESPONSE_LENGTH_CHARS = 'LLM_RESPONSE_LENGTH_CHARS';
  /**
   * The number of model-response turns in the session.
   */
  public const TYPE_LLM_RESPONSE_TURN_COUNT = 'LLM_RESPONSE_TURN_COUNT';
  /**
   * The number of calls to a given tool in the session. Requires
   * `qualifiers.tool_name`.
   */
  public const TYPE_TOOL_CALL_COUNT = 'TOOL_CALL_COUNT';
  /**
   * The value of a named argument to a named tool call. Requires
   * `qualifiers.tool_name` and `qualifiers.tool_parameter_name`, and
   * `data_type`.
   */
  public const TYPE_TOOL_CALL_ARGS = 'TOOL_CALL_ARGS';
  /**
   * The response returned by a named tool call. Requires `qualifiers.tool_name`
   * and `data_type`.
   */
  public const TYPE_TOOL_CALL_RESPONSE = 'TOOL_CALL_RESPONSE';
  /**
   * The number of errors recorded anywhere in the session.
   */
  public const TYPE_ERROR_COUNT = 'ERROR_COUNT';
  /**
   * The agent the session ran against, in the format of AgentResource.agent.
   */
  public const TYPE_AGENT_ID = 'AGENT_ID';
  protected $qualifiersType = GoogleCloudAiplatformV1CustomDetectorConfigFilterFieldQualifiers::class;
  protected $qualifiersDataType = '';
  /**
   * Required. The observable property.
   *
   * @var string
   */
  public $type;

  /**
   * Optional. Additional context for `type`.
   *
   * @param GoogleCloudAiplatformV1CustomDetectorConfigFilterFieldQualifiers $qualifiers
   */
  public function setQualifiers(GoogleCloudAiplatformV1CustomDetectorConfigFilterFieldQualifiers $qualifiers)
  {
    $this->qualifiers = $qualifiers;
  }
  /**
   * @return GoogleCloudAiplatformV1CustomDetectorConfigFilterFieldQualifiers
   */
  public function getQualifiers()
  {
    return $this->qualifiers;
  }
  /**
   * Required. The observable property.
   *
   * Accepted values: TYPE_UNSPECIFIED, USER_PROMPT_TEXT,
   * USER_PROMPT_LENGTH_CHARS, USER_PROMPT_TURN_COUNT, LLM_RESPONSE_TEXT,
   * LLM_RESPONSE_LENGTH_CHARS, LLM_RESPONSE_TURN_COUNT, TOOL_CALL_COUNT,
   * TOOL_CALL_ARGS, TOOL_CALL_RESPONSE, ERROR_COUNT, AGENT_ID
   *
   * @param self::TYPE_* $type
   */
  public function setType($type)
  {
    $this->type = $type;
  }
  /**
   * @return self::TYPE_*
   */
  public function getType()
  {
    return $this->type;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudAiplatformV1CustomDetectorConfigFilterField::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CustomDetectorConfigFilterField');
