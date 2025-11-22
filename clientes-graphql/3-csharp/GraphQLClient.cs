using System;
using System.Net.Http;
using System.Text;
using System.Text.Json;
using System.Threading.Tasks;

namespace GraphQLClientGUI
{
    public class GraphQLClient
    {
        private readonly string _apiUrl;
        private readonly HttpClient _client;

        public GraphQLClient(string apiUrl)
        {
            _apiUrl = apiUrl;
            _client = new HttpClient();
        }

        public async Task<JsonDocument> RequestAsync(string query, object variables = null, string token = null)
        {
            var payload = new { query = query, variables = variables };
            var content = new StringContent(JsonSerializer.Serialize(payload), Encoding.UTF8, "application/json");
            if (!string.IsNullOrEmpty(token))
                _client.DefaultRequestHeaders.Authorization = new System.Net.Http.Headers.AuthenticationHeaderValue("Bearer", token);

            var response = await _client.PostAsync(_apiUrl, content);
            var str = await response.Content.ReadAsStringAsync();
            return JsonDocument.Parse(str);
        }
    }
}
