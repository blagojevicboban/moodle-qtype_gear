@qtype @qtype_gear
Feature: Preview a GEAR 3D question
  As a teacher
  In order to verify my GEAR 3D questions render cleanly for students
  I need to preview them

  Background:
    Given the following "users" exist:
      | username |
      | teacher  |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | 0        |
    And the following "course enrolments" exist:
      | user    | course | role           |
      | teacher | C1     | editingteacher |
    And the following "question categories" exist:
      | contextlevel | reference | name           |
      | Course       | C1        | Test questions |
    And the following "questions" exist:
      | questioncategory | qtype | name     | template |
      | Test questions   | gear  | gear-001 | heart    |

  Scenario: Preview a GEAR 3D question renders its prompt and container
    When I am on the "gear-001" "core_question > preview" page logged in as teacher
    Then I should see "Click the aorta on the 3D heart model."
    And ".que.gear" "css_element" should exist
