# Public catalogue API

All catalogue routes are read-only and return JSON. The API only exposes records whose `status` is `published`; draft, archived, and otherwise unpublished records are not returned by either collection or detail routes.

## Endpoints

| Method | Endpoint | Description |
| --- | --- | --- |
| GET | `/v1/artists` | Published artists |
| GET | `/v1/artists/{id}` | Published artist details |
| GET | `/v1/albums` | Published albums |
| GET | `/v1/albums/{id}` | Published album details |
| GET | `/v1/tracks` | Published tracks |
| GET | `/v1/tracks/{id}` | Published track details |
| GET | `/v1/news` | Published news |
| GET | `/v1/news/{id}` | Published news details |
| GET | `/v1/events` | Published events |
| GET | `/v1/events/{id}` | Published event details |
| GET | `/v1/health` | API health check |

## Collection parameters

- `q`: optional text search. Searches the title/name and other relevant descriptive fields for each resource.
- `page`: 1-based page number (Yii REST pagination).
- `per-page`: page size, clamped to 1–100; defaults to 20.
- `sort`: optional Yii sort expression using only the resource's allow-listed attributes. Each resource has a stable default order.

Example: `GET /v1/albums?q=acustico&per-page=10&page=1`.

## Response shape

Collection responses use Yii's REST serializer and include pagination headers (`X-Pagination-Total-Count`, `X-Pagination-Page-Count`, `X-Pagination-Current-Page`, `X-Pagination-Per-Page`). Detail requests return one model. A missing or unpublished detail returns HTTP 404.

## Access and content rights

This phase intentionally exposes public read operations only. Create, update, and delete operations belong to the authenticated administrative API and are not enabled here. Only publish content for which the project has the necessary rights or authorization; external media may be represented by credited URLs rather than copied into the platform.

## Local validation

From `backend/`, install dependencies with Composer, configure `.env`, run the console migration, and start the API. This pull request has not been executed against a local PHP/MySQL environment; PHP lint, Composer installation, migration execution, and HTTP integration checks remain required before merging.
