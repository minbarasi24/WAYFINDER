# Database overview

Initial tables: users, user_profiles, opportunities, saved_opportunities, applications, opportunity_sources, career_roadmaps, roadmap_steps, admin_reviews.

Planned additions: educations, skills, user_skills, interests, user_interests, achievements, opportunity_eligibility, notifications, employer_profiles, application_events.

Roles:
- job_seeker — default public registration role
- employer — grant only after verification / approved onboarding
- admin — assign manually by a trusted administrator; never expose in public registration

Opportunity lifecycle: draft → pending_review → published / rejected → expired.
