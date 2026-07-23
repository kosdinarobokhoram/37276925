# Negotiation Module

This module provides a reusable negotiation workflow for loan marketplace advertisements. It is intentionally independent of the chat subsystem and only stores an optional conversation reference when needed.

## Included components
- Models: Negotiation, NegotiationOffer, NegotiationHistory
- Services: NegotiationService, NegotiationOfferService, NegotiationValidationService, NegotiationWorkflowService
- Repositories and interfaces
- DTOs, actions, controllers, requests, resources, policies, events, listeners
- Migration for negotiations, negotiation_offers, and negotiation_histories
