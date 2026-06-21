import streamlit as st
import google.generativeai as genai
from PIL import Image

# --- Configuration ---
st.set_page_config(page_title="Handwritten Text Extractor", layout="wide")

# Embed your API key directly (as you prefer)
GOOGLE_API_KEY = "Your_API"  # ← Replace with your actual key

genai.configure(api_key=GOOGLE_API_KEY)

# Title and description
st.title("Text Extractor")
st.markdown("Upload an image. AI will extract the text.")

# --- Upload Image ---
uploaded_file = st.file_uploader("📁 Upload your image (JPG, PNG)", type=["jpg", "jpeg", "png"])

if uploaded_file is not None:
    # Display uploaded image
    image = Image.open(uploaded_file)
    col1, col2 = st.columns([1, 1])
    with col1:
        st.image(image, caption="Uploaded Image", use_container_width=True)

    # --- Extract Button ---
    if st.button("🔍 Extract Text", type="primary", use_container_width=True):
        with st.spinner("🧠 Extracting text..."):
            try:
                # Use PIL Image directly
                model = genai.GenerativeModel("gemini-2.0-flash")
                prompt = """
                Extract the handwritten text from this image exactly as it appears.
                Do not add any explanations, headings, or formatting.
                Return only the raw text, preserving line breaks and spacing.
                """
                response = model.generate_content([prompt, image])

                extracted_text = response.text.strip()

                if extracted_text:
                    st.success("✅ Text extracted successfully!")
                    
                    # Display in a larger, scrollable text area
                    st.subheader("📋 Extracted Text:")
                    st.code(extracted_text, language="text", line_numbers=True)
                     
                else:
                    st.error("❌ No text detected. Try a clearer image.")
                    
            except Exception as e:
                st.error(f"❌ Error: {str(e)}")
                st.info("Common fixes:\n• Check API key\n• Ensure image is clear\n• Try a different image format")
else:
    st.info("👆 Upload an image to begin.")