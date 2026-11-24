const API_URL =
  import.meta.env.PUBLIC_API_URL || "http://127.0.0.1:8000/api";

export function getMotorImageUrl(image?: string | null): string | undefined {
  if (!image) {
    return undefined;
  }

  const normalizedImage = image.trim();

  if (/^(https?:)?\/\//i.test(normalizedImage)) {
    return normalizedImage;
  }

  if (normalizedImage.startsWith("/images/")) {
    return normalizedImage;
  }

  const storagePath = normalizedImage
    .replace(/^\/+/, "")
    .replace(/^storage\//, "");

  return `${new URL(API_URL).origin}/storage/${storagePath}`;
}