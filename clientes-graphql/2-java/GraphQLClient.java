import org.json.JSONObject;
import java.io.*;
import java.net.HttpURLConnection;
import java.net.URL;

public class GraphQLClient {
    private final String apiUrl;

    public GraphQLClient(String apiUrl) {
        this.apiUrl = apiUrl;
    }

    public JSONObject request(String query, JSONObject variables, String token) throws Exception {
        URL url = new URL(apiUrl);
        HttpURLConnection conn = (HttpURLConnection) url.openConnection();
        conn.setRequestMethod("POST");
        conn.setRequestProperty("Content-Type", "application/json");
        if (token != null) conn.setRequestProperty("Authorization", "Bearer " + token);
        conn.setDoOutput(true);

        JSONObject body = new JSONObject();
        body.put("query", query);
        if (variables != null) body.put("variables", variables);

        try (OutputStream os = conn.getOutputStream()) {
            os.write(body.toString().getBytes());
            os.flush();
        }

        StringBuilder resp = new StringBuilder();
        try (BufferedReader br = new BufferedReader(new InputStreamReader(conn.getInputStream()))) {
            String line;
            while ((line = br.readLine()) != null) resp.append(line);
        }

        return new JSONObject(resp.toString());
    }
}
